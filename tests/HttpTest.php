<?php

namespace App\Tests;

class HttpTest extends AppTestCase
{

    /**
     * Output the response status code and headers after the body.
     */
    private function showResponse(): void
    {
        $this->writeFile($this->dir . '/resources/bootstrap.php', $this->readFile($this->dir . '/resources/bootstrap.php') . '
            register_shutdown_function(function () use ($container) {
                echo json_encode([$container->get("response")->getStatusCode()["code"], $container->get("response")->getHeaders()]);
            });
        ');
    }

    /**
     * Trust the proxy used by the REMOTE_ADDR of each request.
     */
    private function trustProxy(): void
    {

        $file = $this->dir . '/config/app.php';
        $config = str_replace("'trusted_proxies' => []", "'trusted_proxies' => ['10.0.0.0/8']", $this->readFile($file), $count);

        $this->assertSame(1, $count);

        $this->writeFile($file, $config);

    }

    public function testHome(): void
    {

        $result = $this->runHttp('/en');

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertStringContainsString('<title>Home</title>', $result['output']);
        $this->assertStringContainsString('<option value="en"  selected>English</option>', $result['output']);
        $this->assertStringContainsString('Welcome!', $result['output']);
        $this->assertStringContainsString('¡Bienvenidos!', $this->runHttp('/es')['output']);

    }

    public function testStatus(): void
    {
        $this->assertStringContainsString('"status":"OK"', $this->runHttp('/status')['output']);
    }

    public function testResponseHeaders(): void
    {

        $this->showResponse();

        $output = $this->runHttp('/en')['output'];

        $this->assertStringContainsString('"X-Application":"Bones"', $output);
        $this->assertStringNotContainsString('X-Application-Version', $output);

    }

    public function testNotFoundUsesErrorsController(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->showResponse();

        $output = $this->runHttp('/en/missing')['output'];

        $this->assertStringContainsString('<title>Page not found</title>', $output);
        $this->assertStringContainsString('Status: <code class="text-red-500">404</code>', $output);
        $this->assertStringContainsString('[404,{', $output);

    }

    public function testServerErrorMessageIsHidden(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->writeFile($this->dir . '/resources/bootstrap.php', '<?php throw new Exception("Sensitive");');

        $output = $this->runHttp('/en')['output'];

        $this->assertStringContainsString('<strong>Message:</strong> Internal Server Error', $output);
        $this->assertStringNotContainsString('Sensitive', $output);

    }

    public function testMaintenanceMode(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->assertSame(0, $this->runCli(['down', '--message=Back soon'])['code']);

        $output = $this->runHttp('/en')['output'];

        $this->assertStringContainsString('<strong>Status:</strong> 503', $output);
        $this->assertStringContainsString('<strong>Message:</strong> Back soon', $output);

        $this->assertSame(0, $this->runCli(['up'])['code']);
        $this->assertStringNotContainsString('503', $this->runHttp('/en')['output']);

    }

    /**
     * Forwarded headers can be set by any client, so they must only be used when sent by a trusted proxy.
     */
    public function testMaintenanceModeAllowListOnlyTrustsConfiguredProxies(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->assertSame(0, $this->runCli(['down', '--allow=1.1.1.1'])['code']);

        $forwarded = ['HTTP_X_FORWARDED_FOR' => '1.1.1.1'];

        // No trusted proxies (default)

        $this->assertStringContainsString('<title>Home</title>', $this->runHttp('/en', ['REMOTE_ADDR' => '1.1.1.1'])['output']);
        $this->assertStringContainsString('<strong>Status:</strong> 503', $this->runHttp('/en', $forwarded)['output']);

        // Trusted proxy

        $this->trustProxy();

        $this->assertStringContainsString('<title>Home</title>', $this->runHttp('/en', $forwarded)['output']);
        $this->assertStringContainsString('<strong>Status:</strong> 503', $this->runHttp('/en', $forwarded + ['REMOTE_ADDR' => '2.2.2.2'])['output']);

    }

    /**
     * A proxy which terminates HTTPS must be trusted, or assets are blocked by the browser as mixed content.
     */
    public function testForwardedHttpsUrlsRequireTrustedProxy(): void
    {

        $forwarded = ['HTTP_X_FORWARDED_PROTO' => 'https'];

        $this->assertStringContainsString('"http://localhost/storage/assets/css/app.css', $this->runHttp('/en', $forwarded)['output']);

        $this->trustProxy();

        $output = $this->runHttp('/en', $forwarded)['output'];

        $this->assertStringContainsString('"https://localhost/storage/assets/css/app.css', $output);
        $this->assertStringNotContainsString('http://localhost', $output);

    }

}
