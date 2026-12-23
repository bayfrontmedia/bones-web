# Events: BootstrapEvents

Actions to perform in order to bootstrap the application.

| Subscription (method)                           | Event           | Priority |
|-------------------------------------------------|-----------------|----------|
| [modifyResponseHeaders](#modifyresponseheaders) | `app.bootstrap` | 10       |

## modifyResponseHeaders

Add the `X-Application` header to the [HTTP response](https://github.com/bayfrontmedia/bones/blob/master/docs/services/response.md).