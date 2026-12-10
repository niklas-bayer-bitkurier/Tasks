<?php

namespace Tasks\Models;

/**
 * Represents an encapsulated ID.
 */
interface IdProvider
{
    /**
     * @var int Represents the ID.
     */
    public int $id {
        get;
    }
}