<?php
    function handleException(Throwable $exception) {
        echo json_encode([
            'code' => $exception->getCode(),
            'error' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getline()
        ]);
    }
    function handleError($errno, $errstr, $errfile, $errline) {
        // Used To Convert Errors To Exceptions, so the handleException() function can see it as exception and does the job
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
    set_error_handler('handleError');
    set_exception_handler('handleException');