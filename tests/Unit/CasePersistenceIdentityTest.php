<?php

declare(strict_types=1);

namespace App\Casing\Tests\Unit;

use App\Casing\Entity\CaseDraftEntity;
use App\Casing\Entity\CaseEntity;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use PHPUnit\Framework\TestCase;

final class CasePersistenceIdentityTest extends TestCase
{
    public function testDraftAndRecordKeepExistingIntegerPrimaryKeys(): void
    {
        $driver = new AttributeDriver([dirname(__DIR__, 2).'/src/Entity']);
        foreach ([CaseDraftEntity::class, CaseEntity::class] as $class) {
            $metadata = new ClassMetadata($class);
            $metadata->initializeReflection(new \Doctrine\Persistence\Mapping\RuntimeReflectionService());
            $driver->loadMetadataForClass($class, $metadata);
            self::assertSame(['id'], $metadata->identifier);
            self::assertSame('integer', $metadata->getTypeOfField('id'));
            self::assertSame(ClassMetadata::GENERATOR_TYPE_AUTO, $metadata->generatorType);
            self::assertNull((new \ReflectionClass($class))->newInstanceWithoutConstructor()->getId());
        }
    }
}
