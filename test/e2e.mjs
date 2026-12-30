// Works the package in a real Neos with a real browser. See .github/workflows/tests.yml.
import assert from "node:assert/strict";
import { chromium } from "playwright";
import { checkDesk } from "../automatio-php/testing/desk-check.mjs";

const base = process.env.SITE ?? "http://127.0.0.1:8080";
const browser = await chromium.launch();
let page;

async function signIn(name) {
  page = await (await browser.newContext({ viewport: { width: 1360, height: 900 }, permissions: ["clipboard-read", "clipboard-write"] })).newPage();
  page.on("pageerror", (error) => console.log("page error:", error.message.slice(0, 300)));
  await page.goto(`${base}/neos/login`);
  await page.locator('input[name*="username"]').fill(name);
  await page.locator('input[name*="password"]').fill("Test-password-1");
  await Promise.all([page.waitForNavigation(), page.locator('button[type="submit"], input[type="submit"]').first().click()]);
  await page.waitForLoadState();
  return page;
}

const module = `${base}/neos/management/automatioResearch`;
const desk = `${base}/neos/automatio-research/desk`;
const form = { do: "read", text: "https://example.com" };

try {
  const editor = await signIn("editor");
  assert.equal((await editor.goto(module)).status(), 200);
  await editor.locator(".automatio-desk__text").waitFor();
  await editor.screenshot({ path: "shots/start.png" });
  await checkDesk(editor, { draft: false });

  await editor.locator(".automatio-desk__kind").first().click();
  await editor.locator(".automatio-desk__text").fill("What is a heat pump, and does it work in winter?");
  await editor.getByRole("button", { name: "Start" }).click();
  await editor.getByRole("button", { name: "Copy with formatting" }).click({ timeout: 40_000 });
  await editor.getByText("Copied").first().waitFor();
  const html = await editor.evaluate(async () => (await (await navigator.clipboard.read())[0].getType("text/html")).text());
  assert.match(html, /<h2>|<li>/);
  assert.doesNotMatch(html, /<script|onerror/i);
  await editor.screenshot({ path: "shots/panel.png", fullPage: true });
  assert.ok(!(await editor.content()).includes("test-key"), "The key is in the page");

  const forged = await editor.request.post(desk, { form });
  assert.ok(forged.status() >= 400, `Without the token: ${forged.status()}`);
  assert.doesNotMatch(await forged.text(), /for examples/);

  await signIn("admin");
  assert.equal((await page.goto(module)).status(), 200);
  await page.locator(".automatio-desk__text").waitFor();

  // A role without the right: no entry in the menu, no page and no answer, also with a valid token.
  const writer = await signIn("writer");
  await writer.goto(`${base}/neos/management`);
  assert.equal(await writer.locator('a[href*="automatioResearch"]').count(), 0);
  const token = await writer.locator("[data-csrf-token]").first().getAttribute("data-csrf-token");
  assert.ok(token);
  assert.ok((await writer.request.get(module)).status() >= 400);
  const refused = await writer.request.post(desk, { form: { ...form, __csrfToken: token } });
  assert.ok(refused.status() >= 400, `Without the right: ${refused.status()}`);
  assert.doesNotMatch(await refused.text(), /for examples/);

  const outside = await (await browser.newContext()).newPage();
  assert.doesNotMatch(await (await outside.request.post(desk, { form })).text(), /for examples/);
  console.log("The package works in Neos.");
} catch (error) {
  await page?.screenshot({ path: "shots/error.png" }).catch(() => {});
  throw error;
} finally {
  await browser.close();
}
