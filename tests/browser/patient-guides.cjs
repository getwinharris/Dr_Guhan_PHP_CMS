// Use the site's published Markdown through the router with synthetic settings.
// Only the PHP fixture selects the practice. Browser requests stay intercepted.
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');
const root = path.resolve(__dirname, '../..');
const origin = 'https://reading.test';
const topic = '/blog/category/hernia';
const guide = '/blog/groin-hernia';

async function check(browser, pages, width, js) {
    const mobile = width < 744;
    const page = await browser.newPage({ viewport: {width, height:844}, hasTouch:mobile,
        javaScriptEnabled:js, serviceWorkers:'block', reducedMotion:'reduce' });
    page.setDefaultTimeout(6000);
    await page.route('**/*', route => {
        const url = new URL(route.request().url());
        if (url.origin !== origin) return route.abort();
        if (url.pathname === '/forms/email-otp' && route.request().method() === 'POST') {
            const request = route.request().postData();
            assert.match(request,/visitor@example.test/);
            assert.match(request,/name="context"\r\n\r\ncontact/);
            if (!request.includes('name="intent"')) return route.fulfill({json:{success:true,message:'Check your test inbox.'}});
            assert.match(request,/name="intent"\r\n\r\nverify/);
            if (!request.includes('123456')) return route.fulfill({status:422,json:{error:'Invalid test code.'}});
            return route.fulfill({json:{success:true,verified_seconds:120}});
        }
        if (route.request().method() !== 'GET') return route.abort();
        if (pages.has(url.pathname)) return route.fulfill({contentType:'text/html', body:pages.get(url.pathname)});
        if (/^\/assets\/images\/practice\/journals\/(?:international-medicine\.png|academicmed\.png|jcdr\.png|rfppl\.svg)$/.test(url.pathname)) {
            return route.fulfill({path:path.join(root,url.pathname)});
        }
        if (['/assets/editorial-rails.js','/assets/email-otp.js','/assets/css/band.css','/assets/navigation-drawer.js','/assets/practice-library.js','/assets/practice-navigation.js','/assets/practice-visit.js','/assets/images/practice/saaga-dr-guhan.webp'].includes(url.pathname)) {
            return route.fulfill({path:path.join(root,url.pathname)});
        }
        return route.abort();
    });
    const activate = link => mobile ? link.tap() : link.press('Enter');
    try {
        await page.goto(origin+'/');
        for (const [id,count] of [['questions',50],['guides',7]]) {
            const row = page.locator('#'+id);
            const cards = row.locator('.practice-reading__grid a');
            const paths = await cards.evaluateAll(items => items.map(a => a.pathname));
            assert.equal(paths.length, count);
            assert.equal(new Set(paths).size, count);
            assert.equal(await row.locator('button').count(), 2);
            assert.equal(await row.locator('img').count(), id === 'guides' ? count : 0);
            assert.equal(await row.locator('svg').count(), id === 'questions' ? count : 0);
            if (id === 'questions') {
                assert.deepEqual(paths.slice(0,3), ['/blog/hernia-repair','/blog/laparoscopic-surgery','/blog/thyroid-nodules']);
            } else {
                assert.deepEqual(paths, ['colorectal','laparoscopy','hernia','digestive-health','surgery','cases','help']
                    .map(slug => '/blog/category/'+slug));
            }
            const next = row.locator('[data-guide-next]');
            assert.equal(await next.isVisible(), js);
            if (!js) {
                assert.equal(await row.locator('a[inert]').count(), 0);
                assert.ok(await row.locator('.practice-reading__viewport').evaluate(el => el.scrollWidth > el.clientWidth));
                continue;
            }
            assert.equal(await row.locator('.practice-reading__grid a:not([inert])').count(), mobile ? 1 : width < 1000 ? 2 : 3);
            await activate(row.locator('[data-guide-prev]'));
            assert.equal(await cards.first().getAttribute('href'), paths.at(-1));
            await activate(next);
            assert.equal(await cards.first().getAttribute('href'), paths[0]);
            if (width === 1440) {
                assert.equal(await cards.evaluateAll(([a,b]) => a.offsetLeft > b.offsetLeft), id === 'questions');
                await page.mouse.move(0, 0);
                await page.emulateMedia({reducedMotion:'no-preference'});
                await row.locator('.practice-reading__viewport').scrollIntoViewIfNeeded();
                await page.waitForFunction(({id,path}) => document.querySelector('#home-'+id+' a').pathname === path,
                    {id,path:paths[1]}, {timeout:10000});
                await cards.nth(1).hover();
                await page.waitForTimeout(2700);
                assert.equal(await cards.first().getAttribute('href'), paths[1]);
                assert.deepEqual(await cards.evaluateAll(items => items.slice(0,3).map(a => a.getBoundingClientRect().width > a.offsetWidth+1)),
                    [false,true,false]);
                assert.equal(await page.locator('.practice-pointer.is-link').evaluate(el => getComputedStyle(el).pointerEvents), 'none');
                await page.mouse.move(6, 500);
                const centred = selector => page.locator(selector).evaluate(element => {
                    const box = element.getBoundingClientRect();
                    return Math.abs(box.x + box.width/2 - 6) < .5 && Math.abs(box.y + box.height/2 - 500) < .5;
                });
                assert.ok(await centred('.practice-pointer > span'));
                await page.mouse.down();
                assert.equal(await page.locator('.practice-tap i').count(), 7);
                assert.ok(await centred('.practice-tap'));
                assert.ok(await centred('.practice-pointer > span'));
                await page.mouse.up();
                await page.locator('.practice-tap').waitFor({state:'detached'});
                await page.emulateMedia({reducedMotion:'reduce'});
                await page.mouse.move(8, 500);
                assert.equal(await page.locator('.practice-pointer').count(), 0);
            }
        }
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        await page.goto(origin+'/about');
        if (js) {
            const finder = page.locator('#practice-find');
            await activate(finder);
            const query = page.locator('#practice-query');
            await query.fill('rectopexy');
            assert.equal(await page.locator('.practice-results a:visible').count(), 1);
            await query.press('ArrowDown');
            assert.equal(await page.locator('.practice-results a:focus').getAttribute('href'), '/blog/case-rectopexy');
            await page.keyboard.press('Escape');
            await page.locator('#practice-finder').waitFor({state:'hidden'});
        } else assert.equal(await page.locator('#practice-find').isVisible(),false);
        await activate(page.locator('.visit-prep summary'));
        const check = page.locator('.visit-prep input').first();
        await check.check();
        if (js) assert.equal(await page.locator('.visit-prep__count').innerText(), '1 of 3');
        const checkLogo = async selector => {
            const logo = page.locator(selector);
            assert.equal(await logo.getAttribute('src'), '/assets/images/practice/saaga-dr-guhan.webp');
            assert.ok(await logo.evaluate(img => {
                const bounds = img.getBoundingClientRect();
                return img.naturalWidth > 0 && bounds.left >= 0 && bounds.right <= innerWidth &&
                    bounds.width >= 160 && Math.abs(bounds.width/bounds.height - img.naturalWidth/img.naturalHeight) < .03;
            }));
        };
        await checkLogo('.site-header .brand img');
        assert.equal(await page.locator('.bio-papers a[href^="https://"]').count(), 7);
        assert.match(await page.locator('.bio-award h3').textContent(), /Third place at ASICON 2020/);
        assert.equal(await page.locator('.bio-timeline li').count(), 6);
        const shown = page.locator('.bio-timeline li:visible time');
        const papers = page.locator('.bio-papers li:visible');
        if (js) {
            assert.equal(await shown.innerText(), '2025');
            const year = page.locator('#bio-years button').nth(3);
            await activate(year);
            assert.equal(await shown.innerText(), '2019');
            await year.press('ArrowRight');
            assert.equal(await shown.innerText(), '2016');
            await activate(page.locator('.bio-step button').last());
            assert.equal(await shown.innerText(), '2012');
            await activate(page.locator('.bio-chronology'));
            assert.equal(await shown.innerText(), '2012');
            assert.equal(await page.locator('#bio-years button').first().getAttribute('aria-pressed'), 'true');
            await activate(page.locator('.bio-mode'));
            assert.deepEqual(await shown.allTextContents(), ['2012','2016','2019','2021','2023','2025']);
            await activate(page.locator('.bio-mode'));
            assert.equal(await shown.innerText(), '2012');
            await activate(page.locator('.bio-filter [data-year="2023"]'));
            assert.equal(await papers.count(), 2);
            assert.equal(await papers.locator('small').filter({hasText:'2023'}).count(), 2);
            await activate(page.locator('.bio-filter button').first());
        } else {
            assert.equal(await shown.count(), 6);
            assert.equal(await page.locator('#bio-years').isVisible(), false);
            assert.equal(await page.locator('.bio-filter').isVisible(), false);
        }
        assert.equal(await papers.count(), 7);
        await page.locator('.bio-papers').scrollIntoViewIfNeeded();
        const hosts = await papers.locator('a').evaluateAll(links => links.map(a => {
            const host = a.querySelector('.bio-host');
            const circle = a.querySelector('.bio-favicon');
            const icon = circle.querySelector('img');
            return [
                host.innerText === a.hostname && a.relList.contains('external') && host.offsetWidth > 0,
                circle.offsetWidth === circle.offsetHeight && getComputedStyle(circle).borderRadius === '50%',
                icon.src.startsWith(location.origin + '/assets/images/practice/journals/'),
                !!a.querySelector('.bio-pdf') === a.pathname.endsWith('.pdf')
            ];
        }));
        assert.ok(hosts.every(row => row.every(Boolean)));
        assert.equal(await papers.locator('.bio-pdf').count(), 2);
        assert.ok((await papers.last().locator('a').getAttribute('href')).endsWith('/16948'));
        if (js) {
            await page.waitForFunction(() => [...document.querySelectorAll('.bio-favicon img')].every(icon => icon.naturalWidth > 0));
            assert.equal(await page.locator('.bio-favicon img').count(), 7);
        }
        await activate(page.locator('#training summary').first());
        assert.ok(await page.locator('#training details[open] p').first().isVisible());
        await activate(page.locator('.bio-index a[href="#experience"]'));
        await page.waitForURL(origin+'/about#experience');
        await activate(page.locator('#experience summary').first());
        assert.ok(await page.locator('#experience details[open] p').isVisible());
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        await page.goto(origin+'/blog');
        const hrefs = selector => page.locator(selector).evaluateAll(links => links.map(a => a.pathname));
        const filters = await hrefs('.blog-categories a[href^="/blog/category/"]');
        assert.deepEqual(await hrefs('.footer-topics a'), filters);
        if (js) {
            const next = page.locator('.guide-paging [data-turn="1"]');
            const featured = page.locator('.guide-slide:visible');
            const firstLink = await featured.getAttribute('href');
            await activate(next);
            assert.equal(await page.locator('.guide-paging b').innerText(), '02');
            assert.notEqual(await featured.getAttribute('href'), firstLink);
            await next.press('ArrowLeft');
            assert.equal(await featured.getAttribute('href'), firstLink);
            const mode = page.locator('.guide-mode');
            await activate(mode);
            assert.equal(await mode.getAttribute('aria-pressed'), 'true');
            assert.equal(await page.locator('[data-guide]:visible').count(),50);
            await activate(mode);
            const search = page.locator('#guide-search-input');
            await search.fill('rectopexy');
            assert.ok(await page.locator('[data-guide]:visible a[href="/blog/case-rectopexy"]').isVisible());
            await search.fill('nomatchingguide');
            assert.ok(await page.locator('.guide-no-match').isVisible());
            await activate(page.locator('.guide-search button'));
            assert.equal(await search.inputValue(), '');
            if (width >= 1200) {
                const menu = page.locator('.practice-dropdown').filter({hasText:'Anal fissure'});
                await activate(menu.locator('summary'));
                const post = menu.locator('a[href="/blog/anal-fissure"]');
                assert.ok(await post.isVisible());
                await post.press('Escape');
                assert.equal(await post.isVisible(), false);
            }
        }
        await activate(page.locator('.menu-toggle'));
        if (js) await checkLogo('.navigation-drawer__brand img');
        await activate(page.locator(js ? 'button[aria-controls="menu-blog"]' : '.nav-branch:has(#menu-blog) summary'));
        assert.deepEqual(await hrefs('#menu-blog a[href^="/blog/category/"]'), filters);
        const link = page.locator('#menu-blog a[href="'+topic+'"]');
        assert.equal(await link.innerText(), 'Hernia surgery');
        await activate(link);
        await page.waitForURL(origin+topic);
        assert.equal(await page.locator('.blog-categories [aria-current]').getAttribute('href'), topic);
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        await activate(page.locator('.blog-card__link[href="'+guide+'"]'));
        await page.waitForURL(origin+guide);
        assert.match(await page.locator('article h1').textContent(), /inguinal or femoral/);
        assert.equal(await page.locator('.blog-post__cta a').getAttribute('href'),'/contact#contact-form');
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        if (js) {
            const enlarge = page.locator('[data-enlarge-text]');
            await activate(enlarge);
            assert.equal(await enlarge.getAttribute('aria-pressed'),'true');
            assert.ok(await page.locator('#guide-text.guide-large').isVisible());
        } else assert.equal(await page.locator('.guide-tools').isVisible(),false);
        await page.goto(origin+'/blog/surgical-atlas');
        assert.ok(await page.locator('.guide-atlas img').count() >= 6);
        if (js) {
            await activate(page.locator('.guide-enlarge').first());
            const viewer = page.locator('.guide-viewer');
            assert.ok(await viewer.isVisible());
            await page.keyboard.press('ArrowRight');
            assert.match(await viewer.locator('[role="status"]').textContent(), /^2 of /);
            await page.keyboard.press('Escape');
            assert.equal(await viewer.isVisible(),false);
        }
        await page.goto(origin+'/contact');
        const submit = page.locator('.contact-form__submit');
        assert.ok(await submit.isDisabled());
        if (js) {
            const email = page.locator('#contact-email');
            await email.fill('visitor@example.test');
            await activate(page.locator('.otp-send'));
            await page.getByText(/Check your test inbox/).waitFor();
            const code = page.locator('#contact-email-otp');
            await code.fill('111111');
            await activate(page.locator('.otp-verify'));
            await page.getByText('Invalid test code.').waitFor();
            assert.ok(await submit.isDisabled());
            await code.fill('123456');
            await activate(page.locator('.otp-verify'));
            await page.getByText(/Email verified/).waitFor();
            assert.ok(await submit.isEnabled());
            await email.fill('changed@example.test');
            assert.ok(await submit.isDisabled());
            assert.equal(await code.inputValue(), '');
        }
    } finally { await page.close(); }
}

(async()=>{
    if (!fs.existsSync(path.join(root,'config/practice.php'))) return;
    const pages = new Map(['/', '/contact', '/about', '/blog', topic, guide, '/blog/surgical-atlas'].map(url => [url,execFileSync('php',
        ['tests/fixtures/public-reading.php',url,'guides'], {cwd:root, encoding:'utf8',
            env:{...process.env, APP_URL:'https://drguhanramasamy.com'}})]));
    const browser = await chromium.launch({channel:'chrome', headless:true});
    try {
        for (const width of [1440,744,743,390,375]) await check(browser,pages,width,true);
        await check(browser,pages,375,false);
    } finally { await browser.close(); }
})().catch(error=>{ console.error(error); process.exitCode=1; });
