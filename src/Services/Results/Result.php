<?php

namespace Tasks\Services\Results;

readonly abstract class Result
{
    public ResultKind $kind;

    protected function __construct(ResultKind $kind)
    {
        $this->kind = $kind;
    }

    public function isSuccess(): bool
    {
        return $this->kind === ResultKind::SUCCESS;
    }
}