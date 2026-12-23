<?php /** @noinspection PhpRedundantMethodOverrideInspection */

namespace App\Exceptions;

use Bayfront\Bones\Abstracts\ExceptionHandler;
use Bayfront\Bones\Application\Utilities\App;
use Bayfront\Bones\Interfaces\ExceptionHandlerInterface;
use Bayfront\HttpResponse\Response;
use Throwable;

/**
 * Exception Handler.
 *
 * Responsible for managing how the app responds to exceptions.
 */
class Handler extends ExceptionHandler implements ExceptionHandlerInterface
{

    /**
     * @inheritDoc
     */
    public function respond(Response $response, Throwable $e): void
    {
        parent::respond($response, $e);
    }

    /**
     * Keep the maintenance mode message when the app.hide_exception_messages config value is TRUE.
     *
     * @inheritDoc
     */
    protected function getDataArray(Response $response, Throwable $e): array
    {

        /** @var array{error: array<string, mixed>} $data */
        $data = parent::getDataArray($response, $e);

        if (App::isDown() && $response->getStatusCode()['code'] === 503) {
            $data['error']['message'] = $e->getMessage();
        }

        return $data;

    }

}