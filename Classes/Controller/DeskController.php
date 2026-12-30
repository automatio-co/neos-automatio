<?php

declare(strict_types=1);

namespace Automatio\Neos\Controller;

use Automatio\Client;
use Automatio\Desk;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\I18n\Translator;
use Neos\Flow\Mvc\Controller\ActionController;
use Neos\Flow\Security\Context;

/**
 * Answers the panel. The browser asks again every few seconds, no request waits for a task.
 * Policy.yaml decides who may call it, and Flow checks the CSRF token.
 */
class DeskController extends ActionController
{
    /**
     * @var string[]
     */
    protected $supportedMediaTypes = ['application/json'];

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

    public function deskAction(): string
    {
        $this->response->setContentType('application/json');
        $key = trim((string) $this->apiKey);
        if ($key === '') {
            $message = $this->translator->translateById('noKey', [], null, null, 'Main', 'Automatio.Neos');
            return (string) json_encode(['ok' => false, 'again' => false, 'message' => $message]);
        }
        $account = $this->securityContext->getAccount();
        $desk = new Desk(new Client($key, null, 'neos'), $key, $account === null ? '' : $account->getAccountIdentifier());
        $fields = $this->request->getHttpRequest()->getParsedBody();
        return (string) json_encode($desk->handle(is_array($fields) ? $fields : []), JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
