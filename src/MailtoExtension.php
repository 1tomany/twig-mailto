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
     * @throws RuntimeException when "ext-filter" is not installed
     */
    public function __construct()
    {
        if (!extension_loaded('filter')) {
            throw new RuntimeException('This library requires "ext-filter" to be installed.');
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
        ];
    }

    /**
     * @throws DomainException when the email address is empty
     * @throws DomainException when the email address is not valid
     */
    public function generateMailto(
        string $email,
        ?string $subject = null,
        ?string $content = null,
    ): string {
        if ('' === $email = trim($email)) {
            throw new DomainException('The email address cannot be empty.');
        }

        $email = strtolower($email);

        if (false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException(sprintf('The email address "%s" is not valid.', $email));
        }

        $query = [];

        if ('' !== $subject = trim((string) $subject)) {
            $query['subject'] = $subject;
        }

        if ('' !== $content = trim((string) $content)) {
            $query['body'] = $content;
        }

        if ([] === $query) {
            return sprintf('mailto:%s', $email);
        }

        return sprintf('mailto:%s?%s', $email, http_build_query($query, '', null, PHP_QUERY_RFC3986));
    }
}
