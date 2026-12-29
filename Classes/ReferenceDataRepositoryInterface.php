<?php

declare(strict_types=1);

namespace Swisscom\ReferenceDataImport;

use Neos\Flow\Persistence\RepositoryInterface;

/**
 * @template T of object
 * @extends RepositoryInterface<T>
 */
interface ReferenceDataRepositoryInterface extends RepositoryInterface
{
    public function findByReferenceDataEntity(object $object): ?object;
}
