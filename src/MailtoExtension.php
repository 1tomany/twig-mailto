<?php

namespace OneToMany\Twig;

use OneToMany\Twig\Exception\DomainException;
use OneToMany\Twig\Exception\RuntimeException;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

use function extension_loaded;
use function filter_var;
use function http_build_query;
use function sprintf;
use function strtolower;
use function trim;

use const FILTER_VALIDATE_EMAIL;
use const PHP_QUERY_RFC3986;

final class MailtoExtension extends AbstractExtension
{
    /**
     * @throws RuntimeException when the "ext-filter" extension is not installed
     */
    public function __construct()
    {
        if (!extension_loaded('filter')) {
            throw new RuntimeException('The "ext-filter" extension is not installed.');
        }
    }

    /**
     * @see Twig\Extension\AbstractExtension
     *
     * @return non-empty-list<TwigFunction>
     */
    #[\Override]
    public function getFunctions(): array
    {
        return [
            new TwigFunction('mailto', [$this, 'generateMailto']),
            new TwigFunction('mailto_link', [$this, 'generateMailtoLink'], ['is_safe' => ['html']]),
        ];
    }

    /**
     * @throws DomainException when the email address is empty
     * @throws DomainException when the email address is not valid
     */
    public function generateMailto(
        string $email,
        string $subject = '',
        string $content = '',
    ): string {
        $email = $this->formatEmail($email);

        if (false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException(sprintf('The email address "%s" is not valid.', $email));
        }

        $query = [];

        if ('' !== $subject = trim($subject)) {
            $query['subject'] = $subject;
        }

        if ('' !== $content = trim($content)) {
            $query['body'] = $content;
        }

        if ([] === $query) {
            return sprintf('mailto:%s', $email);
        }

        return sprintf('mailto:%s?%s', $email, http_build_query($query, '', null, PHP_QUERY_RFC3986));
    }

    public function generateMailtoLink(
        string $email,
        string $subject = '',
        string $content = '',
        ?string $class = null,
        ?string $label = null,
    ): string {
        $classAttr = null;

        if ('' !== $class = trim((string) $class)) {
            $classAttr = sprintf('class="%s"', $class);
        }

        return sprintf('<a href="%s" %s>%s</a>', $this->generateMailto($email, $subject, $content), $classAttr, $label ?? $this->formatEmail($email));
    }

    /**
     * @param string $email
     * @return non-empty-string
     *
     * @throws DomainException when the email address is empty
     */
    private function formatEmail(string $email): string
    {
        if ('' === $email = trim($email)) {
            throw new DomainException('The email address cannot be empty.');
        }

        return strtolower($email);
    }
}
