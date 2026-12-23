# Controllers

The app controllers are located at `/app/Controllers`.

Bones controllers documentation can be found [here](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/controllers.md).

- [Errors](#errors)
- [Home](#home)

## Errors

The Errors controller should only be resolved by the exception handler,
which will have already set the response status code.

It is not used in debug mode, or when the request accepts a JSON response.

| Method     | HTTP status | View                 |
|------------|-------------|----------------------|
| `error404` | `404`       | `examples/pages/404` |

The exception data is available to the view with a key of `exception`.

For more information, see [Bones documentation](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/exceptions.md#exception-handler).

## Home

The Home controller exists to resolve this app's default routes.