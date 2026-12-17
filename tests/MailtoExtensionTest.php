<?php

namespace OneToMany\Twig\Tests;

use OneToMany\Twig\Exception\DomainException;
use OneToMany\Twig\MailtoExtension;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Twig\TwigFunction;

#[Group('UnitTests')]
#[Group('TwigTests')]
final class MailtoExtensionTest extends TestCase
{
    public function testGettingFunctions(): void
    {
        $extension = new MailtoExtension();
        $functions = $extension->getFunctions();

        $this->assertCount(1, $functions);
        $this->assertInstanceOf(TwigFunction::class, $functions[0]);
        $this->assertEquals('mailto', $functions[0]->getName());
    }

    public function testGeneratingMailtoRequiresNonEmptyEmailAddress(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessageIs('The email address cannot be empty.');

        new MailtoExtension()->generateMailto('     ');
    }

    public function testGeneratingMailtoRequiresValidEmailAddress(): void
    {
        $email = 'invalid';

        $this->expectException(DomainException::class);
        $this->expectExceptionMessageIs('The email address "'.$email.'" is not valid.');

        new MailtoExtension()->generateMailto($email);
    }

    public function testGeneratingMailtoLowercasesEmailAddress(): void
    {
        $this->assertStringContainsString('vic@1tomany.com', new MailtoExtension()->generateMailto('VIC@1TOMANY.COM'));
    }
}
