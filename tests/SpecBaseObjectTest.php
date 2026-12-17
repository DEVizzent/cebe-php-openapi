<?php

use cebe\openapi\exceptions\UnknownPropertyException;
use cebe\openapi\spec\License;
use cebe\openapi\spec\Schema;
use cebe\openapi\spec\Type;

class SpecBaseObjectTest extends \PHPUnit\Framework\TestCase
{
    public function testEachClassAnswersFromItsOwnAttributes()
    {
        $schema = new Schema(['type' => 'string']);
        $license = new License(['name' => 'MIT']);

        // read in both orders: the attributes kept for one class must not answer for the other
        $this->assertSame([], $schema->properties);
        $this->assertFalse(isset($license->properties));
        $this->assertNull($license->url);
        $this->assertFalse(isset($schema->url));

        $this->expectException(UnknownPropertyException::class);
        $license->properties;
    }

    public function testSubclassAnswersFromItsOwnAttributes()
    {
        // read the parent class first, so that its attributes are already kept
        $schema = new Schema(['type' => 'string']);
        $this->assertFalse(isset($schema->{'x-flags'}));

        $extended = new class(['type' => 'string']) extends Schema {
            protected function attributes(): array
            {
                return parent::attributes() + ['x-flags' => [Type::STRING]];
            }
        };

        $this->assertSame([], $extended->{'x-flags'});
        $this->assertSame([], $extended->properties);

        $this->expectException(UnknownPropertyException::class);
        $schema->{'x-flags'};
    }
}
