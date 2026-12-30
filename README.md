# Automatio for Neos

Research inside the Neos backend. The package adds a module "Research": an editor asks a question, and the [Automatio](https://automatio.ai) agent searches the web, opens public pages, compares them, and answers with its sources. "Copy with formatting" takes the answer into the page with its headings, lists and links.

- **Research a question.** For example: "Which rules apply to heat pumps in Austria from 2027?"
- **Write a draft** of a text for a page, from sources the agent opened.
- **Check a text.** Each statement is compared with public sources.
- **Read a page.** The text of one public page, as clean text.

It needs an API key of an Automatio account; each question spends credits of that account. English and German.

![The research module in the Neos backend](https://raw.githubusercontent.com/automatio-co/neos-automatio/main/docs/research.png)

## Install

```bash
composer require automatio/neos-automatio
```

Make an API key at [automatio.ai/integrations](https://automatio.ai/integrations?tab=api-keys), switch on agent runs for it and give it a credit limit. New accounts start with 1,000 free credits, without a card.

Set the key as the environment variable `AUTOMATIO_API_KEY`. Or name another variable in your `Settings.yaml`:

```yaml
Automatio:
  Neos:
    apiKey: '%env:MY_AUTOMATIO_KEY%'
```

The module is under Management. Tested in a browser with Neos 9 on PHP 8.4, Neos 8.4 on PHP 8.2 and Neos 8.3 on PHP 8.1.

## Who may use it

Administrators and editors may, restricted editors may not. For a person with another role, add the role `Automatio.Neos:Researcher`. To take the right away from all editors, put this in the `Policy.yaml` of your site:

```yaml
roles:
  'Neos.Neos:Editor':
    privileges:
      - { privilegeTarget: 'Automatio.Neos:Module', permission: DENY }
      - { privilegeTarget: 'Automatio.Neos:Desk', permission: DENY }
```

Administrators inherit the rights of editors, so this takes it from them too.

A person can read only the tasks they started. A task takes from ten seconds to several minutes. The browser asks for the result every few seconds, so no page waits.

## What is sent where

Only the text in the form goes to automatio.ai, nothing else from your site. See the [privacy policy](https://automatio.ai/privacy). An AI writes the answers. Check the sources before you publish.

MIT licence. Questions: support@automatio.ai
