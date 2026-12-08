<?php
declare(strict_types=1);

/**
 * Exceção específica para falhas de comunicação ou respostas de erro da API.
 * O código HTTP fica disponível para que a interface possa tratar cada caso.
 */
class ApiException extends RuntimeException
{
    private int $httpStatus;

    public function __construct(string $message, int $httpStatus = 0)
    {
        parent::__construct($message, $httpStatus);
        $this->httpStatus = $httpStatus;
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }
}
