# Exceptions

The app exceptions are located at `/app/Exceptions`.

Bones exceptions documentation can be found [here](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/exceptions.md).

- [Handler](#handler)

## Handler

The exception handler is located at `/app/Exceptions/Handler.php`.

This file is responsible for managing how the app responds to exceptions.

Messages of exceptions with a 5xx status code are hidden when not in debug mode 
(see the `hide_exception_messages` [app config value](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/config.md#hide_exception_messages)), 
except for the message used when Bones is put into maintenance mode.

For more information, see [exception handler](https://github.com/bayfrontmedia/bones/blob/master/docs/usage/exceptions.md#exception-handler).