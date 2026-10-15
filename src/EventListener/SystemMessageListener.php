<?php

declare(strict_types=1);

namespace ErdmannFreunde\ContaoEolNoticeBundle\EventListener;

use Contao\BackendUser;
use Contao\CoreBundle\Framework\ContaoFramework;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class SystemMessageListener
{
    private ContaoFramework $framework;
    private ?TokenStorageInterface $tokenStorage;
    private bool $enabled;
    private int $warnBeforeDays;
    private string $showTo;

    /**
     * @var array<string, string>
     */
    private array $eolDates;

    private string $messageEol;
    private string $messageWarning;

    /**
     * @param array<string, string> $eolDates
     */
    public function __construct(
        ContaoFramework $framework,
        ?TokenStorageInterface $tokenStorage,
        bool $enabled,
        int $warnBeforeDays,
        string $showTo,
        array $eolDates,
        string $messageEol,
        string $messageWarning
    ) {
        $this->framework = $framework;
        $this->tokenStorage = $tokenStorage;
        $this->enabled = $enabled;
        $this->warnBeforeDays = $warnBeforeDays;
        $this->showTo = $showTo;
        $this->eolDates = $eolDates;
        $this->messageEol = $messageEol;
        $this->messageWarning = $messageWarning;
    }

    public function __invoke(): string
    {
        if (!$this->enabled) {
            return '';
        }

        $this->framework->initialize();

        if (!$this->isUserAllowed()) {
            return '';
        }

        $version = $this->getMajorMinor($this->getContaoVersion());
        if (null === $version || !isset($this->eolDates[$version])) {
            return '';
        }

        try {
            $eol = new \DateTimeImmutable($this->eolDates[$version]);
        } catch (\Exception $e) {
            return '';
        }

        $now = new \DateTimeImmutable('today');
        $diffDays = (int) $now->diff($eol)->format('%r%a');

        if ($diffDays < 0) {
            return $this->renderMessage($this->messageEol, $version, $eol, abs($diffDays));
        }

        if ($diffDays <= $this->warnBeforeDays) {
            return $this->renderMessage($this->messageWarning, $version, $eol, $diffDays);
        }

        return '';
    }

    private function isUserAllowed(): bool
    {
        $user = $this->getBackendUser();

        if (!$user instanceof BackendUser) {
            return false;
        }

        // 'all' = jeder eingeloggte Backend-User; 'admins' = nur Administratoren
        if ('all' === $this->showTo) {
            return true;
        }

        return (bool) $user->isAdmin;
    }

    private function getBackendUser(): ?BackendUser
    {
        // Bevorzugt: Symfony Token Storage. Das Interface gibt es unverändert von
        // Symfony 5.4 bis 8 – anders als die Security-Klasse, die in Symfony 7 entfernt wurde.
        if (null !== $this->tokenStorage) {
            $token = $this->tokenStorage->getToken();
            $user = null !== $token ? $token->getUser() : null;
            if ($user instanceof BackendUser) {
                return $user;
            }
        }

        // Fallback: Contao-Framework (falls kein Token Storage verfügbar ist)
        $userAdapter = $this->framework->getAdapter(BackendUser::class);
        $user = $userAdapter->getInstance();

        return $user instanceof BackendUser ? $user : null;
    }

    private function getContaoVersion(): string
    {
        // ContaoCoreBundle::getVersion() wurde in Contao 5 entfernt; wir nutzen die Konstante,
        // die in beiden Major-Versionen existiert.
        if (\defined('\Contao\CoreBundle\ContaoCoreBundle::VERSION')) {
            return \Contao\CoreBundle\ContaoCoreBundle::VERSION;
        }

        if (method_exists(\Contao\CoreBundle\ContaoCoreBundle::class, 'getVersion')) {
            return \Contao\CoreBundle\ContaoCoreBundle::getVersion();
        }

        return '';
    }

    private function getMajorMinor(string $version): ?string
    {
        if ('' === $version) {
            return null;
        }

        $parts = explode('.', $version);
        if (count($parts) < 2) {
            return null;
        }

        return $parts[0].'.'.$parts[1];
    }

    private function renderMessage(string $template, string $version, \DateTimeImmutable $eol, int $days): string
    {
        return strtr($template, [
            '%version%'  => $version,
            '%eol_date%' => $eol->format('d.m.Y'),
            '%days%'     => (string) $days,
        ]);
    }
}
