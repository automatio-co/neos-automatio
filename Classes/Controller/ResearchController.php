<?php

declare(strict_types=1);

namespace Automatio\Neos\Controller;

use Neos\Flow\Annotations as Flow;
use Neos\Flow\I18n\Translator;
use Neos\Flow\Mvc\Routing\UriBuilder;
use Neos\Flow\Security\Context;
use Neos\Neos\Controller\Module\AbstractModuleController;

/**
 * The page of the module.
 *
 * @Flow\Scope("singleton")
 */
class ResearchController extends AbstractModuleController
{
    private const LABELS = [
        'research', 'draft', 'check', 'read', 'researchHint', 'draftHint', 'checkHint', 'start', 'working', 'starting', 'reading', 'lost',
        'again', 'copy', 'copied', 'insert', 'fresh', 'credits', 'note',
    ];

    /**
     * @Flow\InjectConfiguration(path="apiKey")
     * @var string|null
     */
    protected $apiKey;

    /**
     * @Flow\Inject
     * @var Context
     */
    protected $securityContext;

    /**
     * @Flow\Inject
     * @var Translator
     */
    protected $translator;

    public function indexAction()
    {
        $labels = [];
        foreach (self::LABELS as $label) {
            $labels[$label] = $this->translator->translateById($label, [], null, null, 'Main', 'Automatio.Neos');
        }
        $uriBuilder = new UriBuilder();
        $uriBuilder->setRequest($this->request->getMainRequest());
        $this->view->assignMultiple([
            'hasKey' => trim((string) $this->apiKey) !== '',
            'url' => $uriBuilder->reset()->setFormat('json')->uriFor('desk', [], 'Desk', 'Automatio.Neos'),
            'fields' => json_encode(['__csrfToken' => $this->securityContext->getCsrfProtectionToken()]),
            'labels' => json_encode($labels),
        ]);
    }
}
