<!doctype html>
<html lang="en-US">
<!-- Mirrored from crystalintelligence.com/contact-us/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Jul 2026 13:19:18 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
	<meta charset="UTF-8" />
	<script>
		if (
			navigator.userAgent.match(/MSIE|Internet Explorer/i) ||
			navigator.userAgent.match(/Trident\/7\..*?rv:11/i)
		) {
			var href = document.location.href;
			if (!href.match(/[?&]nowprocket/)) {
				if (href.indexOf("?") == -1) {
					if (href.indexOf("#") == -1) {
						document.location.href = href + "?nowprocket=1";
					} else {
						document.location.href = href.replace("#", "?nowprocket=1#");
					}
				} else {
					if (href.indexOf("#") == -1) {
						document.location.href = href + "&nowprocket=1";
					} else {
						document.location.href = href.replace("#", "&nowprocket=1#");
					}
				}
			}
		}
	</script>
	<script>
		(() => { class RocketLazyLoadScripts { constructor() { this.v = "2.0.5", this.userEvents = ["keydown", "keyup", "mousedown", "mouseup", "mousemove", "mouseover", "mouseout", "touchmove", "touchstart", "touchend", "touchcancel", "wheel", "click", "dblclick", "input"], this.attributeEvents = ["onblur", "onclick", "oncontextmenu", "ondblclick", "onfocus", "onmousedown", "onmouseenter", "onmouseleave", "onmousemove", "onmouseout", "onmouseover", "onmouseup", "onmousewheel", "onscroll", "onsubmit"] } async t() { this.i(), this.o(), /iP(ad|hone)/.test(navigator.userAgent) && this.h(), this.u(), this.l(this), this.m(), this.k(this), this.p(this), this._(), await Promise.all([this.R(), this.L()]), this.lastBreath = Date.now(), this.S(this), this.P(), this.D(), this.O(), this.M(), await this.C(this.delayedScripts.normal), await this.C(this.delayedScripts.defer), await this.C(this.delayedScripts.async), await this.T(), await this.F(), await this.j(), await this.A(), window.dispatchEvent(new Event("rocket-allScriptsLoaded")), this.everythingLoaded = !0, this.lastTouchEnd && await new Promise(t => setTimeout(t, 500 - Date.now() + this.lastTouchEnd)), this.I(), this.H(), this.U(), this.W() } i() { this.CSPIssue = sessionStorage.getItem("rocketCSPIssue"), document.addEventListener("securitypolicyviolation", t => { this.CSPIssue || "script-src-elem" !== t.violatedDirective || "data" !== t.blockedURI || (this.CSPIssue = !0, sessionStorage.setItem("rocketCSPIssue", !0)) }, { isRocket: !0 }) } o() { window.addEventListener("pageshow", t => { this.persisted = t.persisted, this.realWindowLoadedFired = !0 }, { isRocket: !0 }), window.addEventListener("pagehide", () => { this.onFirstUserAction = null }, { isRocket: !0 }) } h() { let t; function e(e) { t = e } window.addEventListener("touchstart", e, { isRocket: !0 }), window.addEventListener("touchend", function i(o) { o.changedTouches[0] && t.changedTouches[0] && Math.abs(o.changedTouches[0].pageX - t.changedTouches[0].pageX) < 10 && Math.abs(o.changedTouches[0].pageY - t.changedTouches[0].pageY) < 10 && o.timeStamp - t.timeStamp < 200 && (window.removeEventListener("touchstart", e, { isRocket: !0 }), window.removeEventListener("touchend", i, { isRocket: !0 }), "INPUT" === o.target.tagName && "text" === o.target.type || (o.target.dispatchEvent(new TouchEvent("touchend", { target: o.target, bubbles: !0 })), o.target.dispatchEvent(new MouseEvent("mouseover", { target: o.target, bubbles: !0 })), o.target.dispatchEvent(new PointerEvent("click", { target: o.target, bubbles: !0, cancelable: !0, detail: 1, clientX: o.changedTouches[0].clientX, clientY: o.changedTouches[0].clientY })), event.preventDefault())) }, { isRocket: !0 }) } q(t) { this.userActionTriggered || ("mousemove" !== t.type || this.firstMousemoveIgnored ? "keyup" === t.type || "mouseover" === t.type || "mouseout" === t.type || (this.userActionTriggered = !0, this.onFirstUserAction && this.onFirstUserAction()) : this.firstMousemoveIgnored = !0), "click" === t.type && t.preventDefault(), t.stopPropagation(), t.stopImmediatePropagation(), "touchstart" === this.lastEvent && "touchend" === t.type && (this.lastTouchEnd = Date.now()), "click" === t.type && (this.lastTouchEnd = 0), this.lastEvent = t.type, t.composedPath && t.composedPath()[0].getRootNode() instanceof ShadowRoot && (t.rocketTarget = t.composedPath()[0]), this.savedUserEvents.push(t) } u() { this.savedUserEvents = [], this.userEventHandler = this.q.bind(this), this.userEvents.forEach(t => window.addEventListener(t, this.userEventHandler, { passive: !1, isRocket: !0 })), document.addEventListener("visibilitychange", this.userEventHandler, { isRocket: !0 }) } U() { this.userEvents.forEach(t => window.removeEventListener(t, this.userEventHandler, { passive: !1, isRocket: !0 })), document.removeEventListener("visibilitychange", this.userEventHandler, { isRocket: !0 }), this.savedUserEvents.forEach(t => { (t.rocketTarget || t.target).dispatchEvent(new window[t.constructor.name](t.type, t)) }) } m() { const t = "return false", e = Array.from(this.attributeEvents, t => "data-rocket-" + t), i = "[" + this.attributeEvents.join("],[") + "]", o = "[data-rocket-" + this.attributeEvents.join("],[data-rocket-") + "]", s = (e, i, o) => { o && o !== t && (e.setAttribute("data-rocket-" + i, o), e["rocket" + i] = new Function("event", o), e.setAttribute(i, t)) }; new MutationObserver(t => { for (const n of t) "attributes" === n.type && (n.attributeName.startsWith("data-rocket-") || this.everythingLoaded ? n.attributeName.startsWith("data-rocket-") && this.everythingLoaded && this.N(n.target, n.attributeName.substring(12)) : s(n.target, n.attributeName, n.target.getAttribute(n.attributeName))), "childList" === n.type && n.addedNodes.forEach(t => { if (t.nodeType === Node.ELEMENT_NODE) if (this.everythingLoaded) for (const i of [t, ...t.querySelectorAll(o)]) for (const t of i.getAttributeNames()) e.includes(t) && this.N(i, t.substring(12)); else for (const e of [t, ...t.querySelectorAll(i)]) for (const t of e.getAttributeNames()) this.attributeEvents.includes(t) && s(e, t, e.getAttribute(t)) }) }).observe(document, { subtree: !0, childList: !0, attributeFilter: [...this.attributeEvents, ...e] }) } I() { this.attributeEvents.forEach(t => { document.querySelectorAll("[data-rocket-" + t + "]").forEach(e => { this.N(e, t) }) }) } N(t, e) { const i = t.getAttribute("data-rocket-" + e); i && (t.setAttribute(e, i), t.removeAttribute("data-rocket-" + e)) } k(t) { Object.defineProperty(HTMLElement.prototype, "onclick", { get() { return this.rocketonclick || null }, set(e) { this.rocketonclick = e, this.setAttribute(t.everythingLoaded ? "onclick" : "data-rocket-onclick", "this.rocketonclick(event)") } }) } S(t) { function e(e, i) { let o = e[i]; e[i] = null, Object.defineProperty(e, i, { get: () => o, set(s) { t.everythingLoaded ? o = s : e["rocket" + i] = o = s } }) } e(document, "onreadystatechange"), e(window, "onload"), e(window, "onpageshow"); try { Object.defineProperty(document, "readyState", { get: () => t.rocketReadyState, set(e) { t.rocketReadyState = e }, configurable: !0 }), document.readyState = "loading" } catch (t) { console.log("WPRocket DJE readyState conflict, bypassing") } } l(t) { this.originalAddEventListener = EventTarget.prototype.addEventListener, this.originalRemoveEventListener = EventTarget.prototype.removeEventListener, this.savedEventListeners = [], EventTarget.prototype.addEventListener = function (e, i, o) { o && o.isRocket || !t.B(e, this) && !t.userEvents.includes(e) || t.B(e, this) && !t.userActionTriggered || e.startsWith("rocket-") || t.everythingLoaded ? t.originalAddEventListener.call(this, e, i, o) : (t.savedEventListeners.push({ target: this, remove: !1, type: e, func: i, options: o }), "mouseenter" !== e && "mouseleave" !== e || t.originalAddEventListener.call(this, e, t.savedUserEvents.push, o)) }, EventTarget.prototype.removeEventListener = function (e, i, o) { o && o.isRocket || !t.B(e, this) && !t.userEvents.includes(e) || t.B(e, this) && !t.userActionTriggered || e.startsWith("rocket-") || t.everythingLoaded ? t.originalRemoveEventListener.call(this, e, i, o) : t.savedEventListeners.push({ target: this, remove: !0, type: e, func: i, options: o }) } } J(t, e) { this.savedEventListeners = this.savedEventListeners.filter(i => { let o = i.type, s = i.target || window; return e !== o || t !== s || (this.B(o, s) && (i.type = "rocket-" + o), this.$(i), !1) }) } H() { EventTarget.prototype.addEventListener = this.originalAddEventListener, EventTarget.prototype.removeEventListener = this.originalRemoveEventListener, this.savedEventListeners.forEach(t => this.$(t)) } $(t) { t.remove ? this.originalRemoveEventListener.call(t.target, t.type, t.func, t.options) : this.originalAddEventListener.call(t.target, t.type, t.func, t.options) } p(t) { let e; function i(e) { return t.everythingLoaded ? e : e.split(" ").map(t => "load" === t || t.startsWith("load.") ? "rocket-jquery-load" : t).join(" ") } function o(o) { function s(e) { const s = o.fn[e]; o.fn[e] = o.fn.init.prototype[e] = function () { return this[0] === window && t.userActionTriggered && ("string" == typeof arguments[0] || arguments[0] instanceof String ? arguments[0] = i(arguments[0]) : "object" == typeof arguments[0] && Object.keys(arguments[0]).forEach(t => { const e = arguments[0][t]; delete arguments[0][t], arguments[0][i(t)] = e })), s.apply(this, arguments), this } } if (o && o.fn && !t.allJQueries.includes(o)) { const e = { DOMContentLoaded: [], "rocket-DOMContentLoaded": [] }; for (const t in e) document.addEventListener(t, () => { e[t].forEach(t => t()) }, { isRocket: !0 }); o.fn.ready = o.fn.init.prototype.ready = function (i) { function s() { parseInt(o.fn.jquery) > 2 ? setTimeout(() => i.bind(document)(o)) : i.bind(document)(o) } return "function" == typeof i && (t.realDomReadyFired ? !t.userActionTriggered || t.fauxDomReadyFired ? s() : e["rocket-DOMContentLoaded"].push(s) : e.DOMContentLoaded.push(s)), this }, s("on"), s("one"), s("off"), t.allJQueries.push(o) } e = o } t.allJQueries = [], o(window.jQuery), Object.defineProperty(window, "jQuery", { get: () => e, set(t) { o(t) } }) } P() { const t = new Map; document.write = document.writeln = function (e) { const i = document.currentScript, o = document.createRange(), s = i.parentElement; let n = t.get(i); void 0 === n && (n = i.nextSibling, t.set(i, n)); const c = document.createDocumentFragment(); o.setStart(c, 0), c.appendChild(o.createContextualFragment(e)), s.insertBefore(c, n) } } async R() { return new Promise(t => { this.userActionTriggered ? t() : this.onFirstUserAction = t }) } async L() { return new Promise(t => { document.addEventListener("DOMContentLoaded", () => { this.realDomReadyFired = !0, t() }, { isRocket: !0 }) }) } async j() { return this.realWindowLoadedFired ? Promise.resolve() : new Promise(t => { window.addEventListener("load", t, { isRocket: !0 }) }) } M() { this.pendingScripts = []; this.scriptsMutationObserver = new MutationObserver(t => { for (const e of t) e.addedNodes.forEach(t => { "SCRIPT" !== t.tagName || !t.src || t.noModule || t.isWPRocket || this.pendingScripts.push({ script: t, promise: new Promise(e => { const i = () => { const i = this.pendingScripts.findIndex(e => e.script === t); i >= 0 && this.pendingScripts.splice(i, 1), e() }; t.addEventListener("load", i, { isRocket: !0 }), t.addEventListener("error", i, { isRocket: !0 }), setTimeout(i, 1e3) }) }) }) }), this.scriptsMutationObserver.observe(document, { childList: !0, subtree: !0 }) } async F() { await this.X(), this.pendingScripts.length ? (await this.pendingScripts[0].promise, await this.F()) : this.scriptsMutationObserver.disconnect() } D() { this.delayedScripts = { normal: [], async: [], defer: [] }, document.querySelectorAll("script[type$=rocketlazyloadscript]").forEach(t => { t.hasAttribute("data-rocket-src") ? t.hasAttribute("async") && !1 !== t.async ? this.delayedScripts.async.push(t) : t.hasAttribute("defer") && !1 !== t.defer || "module" === t.getAttribute("data-rocket-type") ? this.delayedScripts.defer.push(t) : this.delayedScripts.normal.push(t) : this.delayedScripts.normal.push(t) }) } async _() { await this.L(); let t = []; document.querySelectorAll("script[type$=rocketlazyloadscript][data-rocket-src]").forEach(e => { let i = e.getAttribute("data-rocket-src"); if (i && !i.startsWith("data:")) { i.startsWith("//") && (i = location.protocol + i); try { const o = new URL(investigations / ideology - conflict - crypto -in -post - assad - syria / index.html).origin; o !== location.origin && t.push({ src: o, crossOrigin: e.crossOrigin || "module" === e.getAttribute("data-rocket-type") }) } catch (t) { } } }), t = [...new Map(t.map(t => [JSON.stringify(t), t])).values()], this.Y(t, "preconnect") } async G(t) { if (await this.K(), !0 !== t.noModule || !("noModule" in HTMLScriptElement.prototype)) return new Promise(e => { let i; function o() { (i || t).setAttribute("data-rocket-status", "executed"), e() } try { if (navigator.userAgent.includes("Firefox/index.html") || "" === navigator.vendor || this.CSPIssue) i = document.createElement("script"), [...t.attributes].forEach(t => { let e = t.nodeName; "type" !== e && ("data-rocket-type" === e && (e = "type"), "data-rocket-src" === e && (e = "src"), i.setAttribute(e, t.nodeValue)) }), t.text && (i.text = t.text), t.nonce && (i.nonce = t.nonce), i.hasAttribute("src") ? (i.addEventListener("load", o, { isRocket: !0 }), i.addEventListener("error", () => { i.setAttribute("data-rocket-status", "failed-network"), e() }, { isRocket: !0 }), setTimeout(() => { i.isConnected || e() }, 1)) : (i.text = t.text, o()), i.isWPRocket = !0, t.parentNode.replaceChild(i, t); else { const i = t.getAttribute("data-rocket-type"), s = t.getAttribute("data-rocket-src"); i ? (t.type = i, t.removeAttribute("data-rocket-type")) : t.removeAttribute("type"), t.addEventListener("load", o, { isRocket: !0 }), t.addEventListener("error", i => { this.CSPIssue && i.target.src.startsWith("data:") ? (console.log("WPRocket: CSP fallback activated"), t.removeAttribute("src"), this.G(t).then(e)) : (t.setAttribute("data-rocket-status", "failed-network"), e()) }, { isRocket: !0 }), s ? (t.fetchPriority = "high", t.removeAttribute("data-rocket-src"), t.src = s) : t.src = "data:text/javascript;base64," + window.btoa(unescape(encodeURIComponent(t.text))) } } catch (i) { t.setAttribute("data-rocket-status", "failed-transform"), e() } }); t.setAttribute("data-rocket-status", "skipped") } async C(t) { const e = t.shift(); return e ? (e.isConnected && await this.G(e), this.C(t)) : Promise.resolve() } O() { this.Y([...this.delayedScripts.normal, ...this.delayedScripts.defer, ...this.delayedScripts.async], "preload") } Y(t, e) { this.trash = this.trash || []; let i = !0; var o = document.createDocumentFragment(); t.forEach(t => { const s = t.getAttribute && t.getAttribute("data-rocket-src") || t.src; if (s && !s.startsWith("data:")) { const n = document.createElement("link"); n.href = s, n.rel = e, "preconnect" !== e && (n.as = "script", n.fetchPriority = i ? "high" : "low"), t.getAttribute && "module" === t.getAttribute("data-rocket-type") && (n.crossOrigin = !0), t.crossOrigin && (n.crossOrigin = t.crossOrigin), t.integrity && (n.integrity = t.integrity), t.nonce && (n.nonce = t.nonce), o.appendChild(n), this.trash.push(n), i = !1 } }), document.head.appendChild(o) } W() { this.trash.forEach(t => t.remove()) } async T() { try { document.readyState = "interactive" } catch (t) { } this.fauxDomReadyFired = !0; try { await this.K(), this.J(document, "readystatechange"), document.dispatchEvent(new Event("rocket-readystatechange")), await this.K(), document.rocketonreadystatechange && document.rocketonreadystatechange(), await this.K(), this.J(document, "DOMContentLoaded"), document.dispatchEvent(new Event("rocket-DOMContentLoaded")), await this.K(), this.J(window, "DOMContentLoaded"), window.dispatchEvent(new Event("rocket-DOMContentLoaded")) } catch (t) { console.error(t) } } async A() { try { document.readyState = "complete" } catch (t) { } try { await this.K(), this.J(document, "readystatechange"), document.dispatchEvent(new Event("rocket-readystatechange")), await this.K(), document.rocketonreadystatechange && document.rocketonreadystatechange(), await this.K(), this.J(window, "load"), window.dispatchEvent(new Event("rocket-load")), await this.K(), window.rocketonload && window.rocketonload(), await this.K(), this.allJQueries.forEach(t => t(window).trigger("rocket-jquery-load")), await this.K(), this.J(window, "pageshow"); const t = new Event("rocket-pageshow"); t.persisted = this.persisted, window.dispatchEvent(t), await this.K(), window.rocketonpageshow && window.rocketonpageshow({ persisted: this.persisted }) } catch (t) { console.error(t) } } async K() { Date.now() - this.lastBreath > 45 && (await this.X(), this.lastBreath = Date.now()) } async X() { return document.hidden ? new Promise(t => setTimeout(t)) : new Promise(t => requestAnimationFrame(t)) } B(t, e = window) { return e === document && "readystatechange" === t || (e === document && "DOMContentLoaded" === t || (e === window && "DOMContentLoaded" === t || (e === window && "load" === t || e === window && "pageshow" === t))) } static run() { (new RocketLazyLoadScripts).t() } } RocketLazyLoadScripts.run() })();
	</script>

	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
	<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />

	<!-- This site is optimized with the Yoast SEO Premium plugin v24.6 (Yoast SEO v28.0) - https://yoast.com/product/yoast-seo-premium-wordpress/ -->
	<title>Get in touch with our global team - International Financial Security Bureau (IFSB)</title>

	<link rel="preload" data-rocket-preload as="image" href="rohirov/2024/07/Group-2-1.png" fetchpriority="high" />
	<meta name="description"
		content="Need guidance on International Financial Security Bureau (IFSB) services or compliance? Want to reach out about a press opportunity? Our team is ready to help worldwide" />
	<link rel="canonical" href="index.html" />
	<meta property="og:locale" content="en_US" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="Contact us" />
	<meta property="og:description"
		content="Need guidance on International Financial Security Bureau (IFSB) services or compliance? Want to reach out about a press opportunity? Our team is ready to help worldwide" />
	<meta property="og:url" content="https://crystalintelligence.com/contact-us/" />
	<meta property="og:site_name" content="International Financial Security Bureau (IFSB)" />
	<meta property="article:publisher" content="https://www.facebook.com/CrystalBlockchainAnalytics" />
	<meta property="article:modified_time" content="2026-04-21T15:05:24+00:00" />
	<meta property="og:image" content="https://crystalintelligence.com/rohirov/2026/03/19-1.jpg" />
	<meta property="og:image:width" content="1920" />
	<meta property="og:image:height" content="1080" />
	<meta property="og:image:type" content="image/jpeg" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:site" content="@CrystalPlatform" />
	<meta name="twitter:label1" content="Est. reading time" />
	<meta name="twitter:data1" content="12 minutes" />
	<script type="application/ld+json" class="yoast-schema-graph">
            {
                "@context": "https:\/\/schema.org",
                "@graph": [
                    {
                        "@type": "WebPage",
                        "@id": "https:\/\/crystalintelligence.com\/contact-us\/",
                        "url": "https:\/\/crystalintelligence.com\/contact-us\/",
                        "name": "Get in touch with our global team - International Financial Security Bureau (IFSB)",
                        "isPartOf": { "@id": "https:\/\/crystalintelligence.com\/#website" },
                        "primaryImageOfPage": { "@id": "https:\/\/crystalintelligence.com\/contact-us\/#primaryimage" },
                        "image": { "@id": "https:\/\/crystalintelligence.com\/contact-us\/#primaryimage" },
                        "thumbnailUrl": "https:\/\/crystalintelligence.com\/rohirov\/2025\/12\/Sales-enquiries_Icon.svg",
                        "datePublished": "2024-07-02T15:51:13+00:00",
                        "dateModified": "2026-04-21T15:05:24+00:00",
                        "description": "Need guidance on International Financial Security Bureau (IFSB) services or compliance? Want to reach out about a press opportunity? Our team is ready to help worldwide",
                        "breadcrumb": { "@id": "https:\/\/crystalintelligence.com\/contact-us\/#breadcrumb" },
                        "inLanguage": "en-US",
                        "potentialAction": [
                            { "@type": "ReadAction", "target": ["https:\/\/crystalintelligence.com\/contact-us\/"] }
                        ]
                    },
                    {
                        "@type": "ImageObject",
                        "inLanguage": "en-US",
                        "@id": "https:\/\/crystalintelligence.com\/contact-us\/#primaryimage",
                        "url": "https:\/\/crystalintelligence.com\/rohirov\/2025\/12\/Sales-enquiries_Icon.svg",
                        "contentUrl": "https:\/\/crystalintelligence.com\/rohirov\/2025\/12\/Sales-enquiries_Icon.svg",
                        "width": 44,
                        "height": 44
                    },
                    {
                        "@type": "BreadcrumbList",
                        "@id": "https:\/\/crystalintelligence.com\/contact-us\/#breadcrumb",
                        "itemListElement": [
                            {
                                "@type": "ListItem",
                                "position": 1,
                                "name": "Home",
                                "item": "https:\/\/crystalintelligence.com\/"
                            },
                            { "@type": "ListItem", "position": 2, "name": "Contact us" }
                        ]
                    },
                    {
                        "@type": "WebSite",
                        "@id": "https:\/\/crystalintelligence.com\/#website",
                        "url": "https:\/\/crystalintelligence.com\/",
                        "name": "International Financial Security Bureau (IFSB)",
                        "description": "International Financial Security Bureau (IFSB) provides transaction monitoring and analysis for financial institutions",
                        "publisher": { "@id": "https:\/\/crystalintelligence.com\/#organization" },
                        "potentialAction": [
                            {
                                "@type": "SearchAction",
                                "target": {
                                    "@type": "EntryPoint",
                                    "urlTemplate": "https:\/\/crystalintelligence.com\/?s={search_term_string}"
                                },
                                "query-input": {
                                    "@type": "PropertyValueSpecification",
                                    "valueRequired": true,
                                    "valueName": "search_term_string"
                                }
                            }
                        ],
                        "inLanguage": "en-US"
                    },
                    {
                        "@type": "Organization",
                        "@id": "https:\/\/crystalintelligence.com\/#organization",
                        "name": "International Financial Security Bureau (IFSB)",
                        "alternateName": "International Financial Security Bureau (IFSB)",
                        "url": "https:\/\/crystalintelligence.com\/",
                        "logo": {
                            "@type": "ImageObject",
                            "inLanguage": "en-US",
                            "@id": "https:\/\/crystalintelligence.com\/#\/schema\/logo\/image\/",
                            "url": "https:\/\/crystalintelligence.com\/rohirov\/2025\/09\/crystal-intelligence-logo.svg",
                            "contentUrl": "https:\/\/crystalintelligence.com\/rohirov\/2025\/09\/crystal-intelligence-logo.svg",
                            "width": 152,
                            "height": 42,
                            "caption": "International Financial Security Bureau (IFSB)"
                        },
                        "image": { "@id": "https:\/\/crystalintelligence.com\/#\/schema\/logo\/image\/" },
                        "sameAs": [
                            "https:\/\/www.facebook.com\/CrystalBlockchainAnalytics",
                            "index.html\/\/x.com\/CrystalPlatform",
                            "https:\/\/www.linkedin.com\/company\/crystal-blockchain-analytics\/"
                        ]
                    }
                ]
            }
        </script>
	<!-- / Yoast SEO Premium plugin. -->

	<link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed"
		href="dacomuf/oembed/1.0/embed2602.json?url=https%3A%2F%2Fcrystalintelligence.com%2Fcontact-us%2F" />
	<link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed"
		href="dacomuf/oembed/1.0/embedf9a0?url=https%3A%2F%2Fcrystalintelligence.com%2Fcontact-us%2F&amp;format=xml" />
	<link rel="stylesheet" href="licuvar/cache/wph/7e51032e.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/d8066139.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/1ae7a303.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/dc3f11eb.css" media="all" />
	<link rel="stylesheet" id="crystal-styles-css" href="licuvar/cache/wph/f0cc7a56.css" media="all" />
	<link rel="stylesheet" id="crystal-icons-css" href="licuvar/cache/wph/9975147a.css" media="all" />
	<link rel="stylesheet" id="swiper-css-css" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
		media="all" />
	<link rel="stylesheet" id="elementor-frontend-css" href="licuvar/cache/wph/536131cb.css" media="all" />
	<link rel="stylesheet" id="widget-image-css" href="licuvar/cache/wph/af7f2a5a.css" media="all" />
	<link rel="stylesheet" id="widget-heading-css" href="licuvar/cache/wph/fb90e47e.css" media="all" />
	<link rel="stylesheet" id="e-motion-fx-css" href="licuvar/cache/wph/90488a0f.css" media="all" />
	<link rel="stylesheet" id="widget-icon-box-css" href="licuvar/cache/wph/22d59ffe.css" media="all" />
	<link rel="stylesheet" id="widget-image-box-css" href="licuvar/cache/wph/5586e2d1.css" media="all" />
	<link rel="stylesheet" id="e-animation-fadeIn-css" href="licuvar/cache/wph/bfc3c11f.css" media="all" />
	<link rel="stylesheet" id="widget-mega-menu-css" href="licuvar/cache/wph/731e6b8f.css" media="all" />
	<link rel="stylesheet" id="widget-nav-menu-css" href="licuvar/cache/wph/9f76215a.css" media="all" />
	<link rel="stylesheet" id="e-sticky-css" href="licuvar/cache/wph/10291ab3.css" media="all" />
	<link rel="stylesheet" id="e-animation-slideInRight-css" href="licuvar/cache/wph/9035d69b.css" media="all" />
	<link rel="stylesheet" id="widget-off-canvas-css" href="licuvar/cache/wph/95968c46.css" media="all" />
	<link rel="stylesheet" id="widget-icon-list-css" href="licuvar/cache/wph/9b080c5a.css" media="all" />
	<link rel="stylesheet" id="elementor-post-34244-css" href="licuvar/cache/wph/dc1116ac.css" media="all" />
	<link rel="stylesheet" id="widget-spacer-css" href="licuvar/cache/wph/00cf557f.css" media="all" />
	<link rel="stylesheet" id="swiper-css" href="licuvar/cache/wph/a2f20e48.css" media="all" />
	<link rel="stylesheet" id="e-swiper-css" href="licuvar/cache/wph/57fa4485.css" media="all" />
	<link rel="stylesheet" id="widget-loop-common-css" href="licuvar/cache/wph/7367830d.css" media="all" />
	<link rel="stylesheet" id="widget-loop-carousel-css" href="licuvar/cache/wph/08f63a31.css" media="all" />
	<link rel="stylesheet" id="elementor-post-27942-css" href="licuvar/cache/wph/f69ea5a3.css" media="all" />
	<link rel="stylesheet" id="elementor-post-34250-css" href="licuvar/cache/wph/0a25585b.css" media="all" />
	<link rel="stylesheet" id="elementor-post-34236-css" href="licuvar/cache/wph/c3a80cc0.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/abc69c62.css" media="all" />
	<script type="text/rocketlazyloadscript" id="jquery-core-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/jquery.min.js?ver=3.7.1"></script>
	<script type="text/rocketlazyloadscript" id="jquery-migrate-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/jquery-migrate.min.js?ver=3.4.1"></script>
	<script id="main-js-js-extra">
		var my_ajax_object = {
			ajax_url: "https://crystalintelligence.com/magiqih",
			load_more_posts_nonce: "c648e97626",
			search_posts_nonce: "fb254ba86a",
		};
		//# sourceURL=main-js-js-extra
	</script>
	<script type="text/rocketlazyloadscript" data-minify="1" id="main-js-js"
		data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/wp-content/themes/International Financial Security Bureau (IFSB)/assets/js/main.js?ver=1784647508"></script>
	<link rel="https://api.w.org/" href="dacomuf/index.html" />
	<link rel="alternate" title="JSON" type="application/json" href="dacomuf/wp/v2/pages/27942.json" />
	<link rel="shortlink" href="indexe510.html?p=27942" />
	<!-- DO NOT COPY THIS SNIPPET! Start of Page Analytics Tracking for HubSpot WordPress plugin v11.3.65-->
	<script type="text/rocketlazyloadscript" class="hsq-set-content-id" data-content-id="standard-page">
            var _hsq = _hsq || [];
            _hsq.push(["setContentType", "standard-page"]);
        </script>
	<!-- DO NOT COPY THIS SNIPPET! End of Page Analytics Tracking for HubSpot WordPress plugin -->

	<!-- This site is optimized with the Schema plugin v1.7.9.6 - https://schema.press -->
	<script type="application/ld+json">
            {
                "@context": "https:\/\/schema.org\/",
                "@type": "Article",
                "mainEntityOfPage": { "@type": "WebPage", "@id": "https:\/\/crystalintelligence.com\/contact-us\/" },
                "url": "https:\/\/crystalintelligence.com\/contact-us\/",
                "headline": "Contact us",
                "datePublished": "2024-07-02T17:51:13+02:00",
                "dateModified": "2026-04-21T17:05:24+02:00",
                "publisher": {
                    "@type": "Organization",
                    "@id": "https:\/\/crystalintelligence.com\/#organization",
                    "name": "International Financial Security Bureau (IFSB)",
                    "logo": { "@type": "ImageObject", "url": "", "width": 600, "height": 60 }
                },
                "image": {
                    "@type": "ImageObject",
                    "url": "https:\/\/crystalintelligence.com\/rohirov\/2025\/12\/Sales-enquiries_Icon.svg",
                    "width": 696,
                    "height": "44"
                },
                "description": "Get in touch with our global team Need guidance on International Financial Security Bureau (IFSB) services or compliance? Our team is ready to help Sales enquiries Interested in our monitoring and compliance solutions? Fill the form or email us.sales@crystalintelligence.com Partners Want to become a reseller or referral partner to help you scale or",
                "author": {
                    "@type": "Person",
                    "name": "administrator",
                    "url": "https:\/\/crystalintelligence.com\/telotan\/administrator\/",
                    "image": {
                        "@type": "ImageObject",
                        "url": "https:\/\/secure.gravatar.com\/avatar\/fb1a4757f83b74e5a87c1554c8689bab12d09674f9e15db366c3636ab452004c?s=96&d=mm&r=g",
                        "height": 96,
                        "width": 96
                    },
                    "sameAs": ["https:\/\/crystalintelligence.com"]
                }
            }
        </script>

	<script type="text/rocketlazyloadscript">
            document.documentElement.className = document.documentElement.className.replace('no-js', 'js');
        </script>
	<link rel="stylesheet" href="licuvar/cache/wph/056aa779.css" media="all" />

	<script type="text/rocketlazyloadscript" data-noptimize="1">

            window.hubcache = {
                forms: [],
                letsgo: function() {
                    if (window.hbspt && window.hbspt.forms && window.hbspt.forms.create.toString().indexOf('hubcache') === -1) {
                        console.log("HubSpot loaded. Rendering " + this.forms.length + " queued forms.");
                        this.forms.forEach(function(config) {
                            hbspt.forms.create(config);
                        });
                        this.forms = [];
                    }
                }
            };


            window.hbspt = {
                forms: {
                    create: function(config) {
                        // A. Auto-detect location: Create a placeholder div right where this script is running
                        if (!config.target) {
                            var uniqueId = 'hs-lazy-' + Math.floor(Math.random() * 1000000);

                            // This captures the exact location of the embed code
                            var currentScript = document.currentScript || (function() {
                                var scripts = document.getElementsByTagName('script');
                                return scripts[scripts.length - 1];
                            })();

                            var placeholder = document.createElement('div');
                            placeholder.id = uniqueId;

                            if (currentScript && currentScript.parentNode) {
                                currentScript.parentNode.insertBefore(placeholder, currentScript);
                                config.target = '#' + uniqueId;
                            }
                        }

                        // B. Queue the form for later
                        window.hubcache.forms.push(config);
                    }
                }
            };


            function loadRealHubSpot() {
                if (window.hubspotLoaded) return;
                window.hubspotLoaded = true;

                var script = document.createElement('script');
                script.src = "http://js.hsforms.net/forms/v2.js";
                script.onload = function() { window.hubcache.letsgo(); };
                document.body.appendChild(script);
            }



            document.addEventListener('DOMContentLoaded', function () {
              loadRealHubSpot();
            });
        </script>
	<link rel="stylesheet" href="licuvar/cache/wph/dc5c9045.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/68e9a75a.css" media="all" />
	<link rel="icon" href="rohirov/2026/06/round.svg" sizes="32x32" />
	<link rel="icon" href="rohirov/2026/06/round.svg" sizes="192x192" />
	<link rel="apple-touch-icon" href="rohirov/2026/06/round.svg" />
	<meta name="msapplication-TileImage" content="https://crystalintelligence.com/rohirov/2026/06/round.svg" />
</head>

<body
	class="wp-singular page-template-default page page-id-27942 wp-custom-logo wp-theme-Crystal elementor-default elementor-kit-34244 elementor-page elementor-page-27942">
	<!-- Google Tag Manager (noscript) -->
	<noscript data-cookieconsent="ignore"><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WMRT7Q9"
			height="0" width="0" style="display: none; visibility: hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<script type="text/rocketlazyloadscript" data-rocket-type="text/javascript">
            _linkedin_partner_id = "3502802";
            window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
            window._linkedin_data_partner_ids.push(_linkedin_partner_id);
        </script>

	<script type="text/rocketlazyloadscript" data-rocket-type="text/javascript">
            (function(l) {
             if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
              window.lintrk.q=[]}
             var s = document.getElementsByTagName("script")[0];
             var b = document.createElement("script");
             b.type = "text/javascript";b.async = true;
             b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
             s.parentNode.insertBefore(b, s);})(window.lintrk);
        </script>

	<noscript><img height="1" width="1" style="display: none" alt=""
			src="https://px.ads.linkedin.com/collect/?pid=3502802&amp;fmt=gif" /></noscript>
	<header data-elementor-type="header" data-elementor-id="34250"
		class="elementor elementor-34250 elementor-location-header" data-elementor-post-type="elementor_library">
		<div class="elementor-element elementor-element-59b7eac4 e-flex e-con-boxed e-con e-parent" data-id="59b7eac4"
			data-element_type="container" data-e-type="container"
			data-settings='{"background_background":"classic","sticky":"top","sticky_on":["widescreen","desktop","laptop","tablet_extra","tablet","mobile_extra","mobile"],"sticky_offset":0,"sticky_effects_offset":0,"sticky_anchor_link_offset":0}'>
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-6bb086fc elementor-widget elementor-widget-theme-site-logo elementor-widget-image"
					data-id="6bb086fc" data-element_type="widget" data-e-type="widget"
					data-widget_type="theme-site-logo.default">
					<div class="elementor-widget-container">
						<a href="index.html">
							<img width="155" height="41"
								data-src="logo.png"
								class="attachment-full size-full wp-image-36094 lazyload" alt=""
								src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
								style="--smush-placeholder-width: 155px; --smush-placeholder-aspect-ratio: 155/41" />
						</a>
					</div>
				</div>
				<div class="elementor-element elementor-element-43c6eaa7 elementor-hidden-tablet elementor-hidden-mobile_extra elementor-hidden-mobile elementor_custom_menu e-full_width e-n-menu-layout-horizontal e-n-menu-tablet elementor-widget elementor-widget-n-menu"
					data-id="43c6eaa7" data-element_type="widget" data-e-type="widget"
					data-settings='{"menu_items":[{"_id":"000a5da","item_title":"Products","item_dropdown_content":"yes","item_link":{"url":"","is_external":"","nofollow":"","custom_attributes":""},"item_icon":{"value":"","library":""},"item_icon_active":null,"element_id":""},{"item_title":"Services","_id":"5a06184","item_dropdown_content":"yes","item_link":{"url":"","is_external":"","nofollow":"","custom_attributes":""},"item_icon":{"value":"","library":""},"item_icon_active":null,"element_id":""},{"item_title":"Insights","_id":"9289bbd","item_dropdown_content":"yes","item_link":{"url":"","is_external":"","nofollow":"","custom_attributes":""},"item_icon":{"value":"","library":""},"item_icon_active":null,"element_id":""},{"item_title":"Partners","_id":"ee4307e","item_dropdown_content":"yes","item_link":{"url":"","is_external":"","nofollow":"","custom_attributes":""},"item_icon":{"value":"","library":""},"item_icon_active":null,"element_id":""},{"_id":"f86d016","item_title":"Company","item_dropdown_content":"yes","item_link":{"url":"","is_external":"","nofollow":"","custom_attributes":""},"item_icon":{"value":"","library":""},"item_icon_active":null,"element_id":""}],"item_position_horizontal":"center","open_animation":"fadeIn","open_on":"click","content_width":"full_width","item_layout":"horizontal","horizontal_scroll":"disable","breakpoint_selector":"tablet","menu_item_title_distance_from_content":{"unit":"px","size":0,"sizes":[]},"menu_item_title_distance_from_content_widescreen":{"unit":"px","size":"","sizes":[]},"menu_item_title_distance_from_content_laptop":{"unit":"px","size":"","sizes":[]},"menu_item_title_distance_from_content_tablet_extra":{"unit":"px","size":"","sizes":[]},"menu_item_title_distance_from_content_tablet":{"unit":"px","size":"","sizes":[]},"menu_item_title_distance_from_content_mobile_extra":{"unit":"px","size":"","sizes":[]},"menu_item_title_distance_from_content_mobile":{"unit":"px","size":"","sizes":[]}}'
					data-widget_type="mega-menu.default">
					<div class="elementor-widget-container">
						<?php include('import/header.php'); ?>
					</div>
				</div>
				
				<div class="elementor-element elementor-element-48b3ebdc elementor-hidden-widescreen elementor-hidden-desktop elementor-hidden-laptop elementor-hidden-tablet_extra elementor-widget elementor-widget-html"
					data-id="48b3ebdc" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
					<div class="elementor-widget-container">
						<a href="#elementor-action%253Aaction%253Doff_canvas%253Atoggle%2526settings%253DeyJpZCI6IjE2NGNkZWUiLCJkaXNwbGF5TW9kZSI6InRvZ2dsZSJ9"
							aria-expanded="false" class="menu hamburger-button"
							onclick="this.classList.toggle('opened');this.setAttribute('aria-expanded', this.classList.contains('opened')); closeAllSubMenus(this);"
							aria-label="Main Menu" id="main_menu">
							<svg width="32" height="32" viewBox="0 0 100 100">
								<path class="line line1"
									d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058" />
								<path class="line line2" d="M 20,50 H 80" />
								<path class="line line3"
									d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942" />
							</svg>
						</a>

						<script type="text/rocketlazyloadscript">
                                function closeAllSubMenus(button) {
                                  // Only close submenus if button is being closed (not opened)
                                  if (!button.classList.contains('opened')) {
                                    setTimeout(() => {
                                      // Find all open off-canvas elements
                                      const openOffCanvas = document.querySelectorAll('.e-off-canvas[aria-hidden="false"]');

                                      openOffCanvas.forEach(panel => {
                                        const panelId = panel.id.replace('off-canvas-', '');

                                        // Don't close the main menu (it closes itself), only close submenus
                                        if (panelId !== '164cdee ') {
                                          // Find any close button/link in this panel and click it
                                          const closeLink = panel.querySelector('[href*="off_canvas%3Aclose"]');
                                          if (closeLink) {
                                            closeLink.click();
                                          }
                                        }
                                      });
                                    }, 50);
                                  }
                                }
                            </script>

						<link rel="stylesheet" href="licuvar/cache/wph/718d27a8.css" media="all" />
					</div>
				</div>
			</div>
		</div>
		
		<?php include('import/nav-mobile.php'); ?>
	</header>
	<div data-elementor-type="wp-page" data-elementor-id="27942" class="elementor elementor-27942"
		data-elementor-post-type="page">
		<div class="elementor-element elementor-element-2f0235db e-flex e-con-boxed e-con e-parent" data-id="2f0235db"
			data-element_type="container" data-e-type="container">
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-5b88f4de elementor-widget elementor-widget-spacer"
					data-id="5b88f4de" data-element_type="widget" data-e-type="widget"
					data-widget_type="spacer.default">
					<div class="elementor-widget-container">
						<div class="elementor-spacer">
							<div class="elementor-spacer-inner"></div>
						</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-20eb127d e-con-full e-flex e-con e-child"
					data-id="20eb127d" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-62ecc361 elementor-widget-laptop__width-initial elementor-widget-tablet_extra__width-initial elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget-widescreen__width-initial elementor-widget elementor-widget-heading"
						data-id="62ecc361" data-element_type="widget" data-e-type="widget"
						data-widget_type="heading.default">
						<div class="elementor-widget-container">
							<h1 class="elementor-heading-title elementor-size-default">
								Get in touch with our global team
							</h1>
						</div>
					</div>
					<div class="elementor-element elementor-element-64cb340b elementor-widget elementor-widget-heading"
						data-id="64cb340b" data-element_type="widget" data-e-type="widget"
						data-widget_type="heading.default">
						<div class="elementor-widget-container">
							<p class="elementor-heading-title elementor-size-default">
								Need guidance on International Financial Security Bureau (IFSB) services or compliance? Our team is ready to help
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="elementor-element elementor-element-623c0ad7 e-flex e-con-boxed e-con e-parent" data-id="623c0ad7"
			data-element_type="container" data-e-type="container">
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-2aedfd78 e-con-full e-flex e-con e-child"
					data-id="2aedfd78" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-20c87576 e-con-full e-flex e-con e-child"
						data-id="20c87576" data-element_type="container" data-e-type="container"
						data-settings='{"background_background":"classic"}'>
						<div class="elementor-element elementor-element-47427202 e-con-full e-flex e-con e-child"
							data-id="47427202" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-215b5100 elementor-widget elementor-widget-image"
								data-id="215b5100" data-element_type="widget" data-e-type="widget"
								data-widget_type="image.default">
								<div class="elementor-widget-container">
									<img decoding="async" width="44" height="44"
										data-src="https://crystalintelligence.com/rohirov/2025/12/Sales-enquiries_Icon.svg"
										class="attachment-full size-full wp-image-34572 lazyload" alt=""
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										style="
                                                --smush-placeholder-width: 44px;
                                                --smush-placeholder-aspect-ratio: 44/44;
                                            " />
								</div>
							</div>
							<div class="elementor-element elementor-element-627b3351 elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading"
								data-id="627b3351" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<h4 class="elementor-heading-title elementor-size-default">Sales enquiries</h4>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-26e793b9 e-con-full e-flex e-con e-child"
							data-id="26e793b9" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-73cf9b3e elementor-widget elementor-widget-text-editor"
								data-id="73cf9b3e" data-element_type="widget" data-e-type="widget"
								data-widget_type="text-editor.default">
								<div class="elementor-widget-container">
									<p>
										Interested in our monitoring and compliance solutions? Fill the form or
										email us.
									</p>
									<p>
										<span style="color: #000000"><a style="color: #000000"
												href="cdn-cgi/l/email-protection.html#a2d1c3cec7d1e2c1d0dbd1d6c3cecbccd6c7cececbc5c7ccc1c78cc1cdcf"><span
													class="__cf_email__"
													data-cfemail="6c1f0d00091f2c0f1e151f180d00050218090000050b09020f09420f0301">[email&#160;protected]</span></a></span>
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-640ba66 e-con-full e-flex e-con e-child"
						data-id="640ba66" data-element_type="container" data-e-type="container"
						data-settings='{"background_background":"classic"}'>
						<div class="elementor-element elementor-element-73f321d7 e-con-full e-flex e-con e-child"
							data-id="73f321d7" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-1416ffae elementor-widget elementor-widget-image"
								data-id="1416ffae" data-element_type="widget" data-e-type="widget"
								data-widget_type="image.default">
								<div class="elementor-widget-container">
									<img decoding="async" width="44" height="44"
										data-src="https://crystalintelligence.com/rohirov/2025/12/Partners_Icon.svg"
										class="attachment-full size-full wp-image-34574 lazyload" alt=""
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										style="
                                                --smush-placeholder-width: 44px;
                                                --smush-placeholder-aspect-ratio: 44/44;
                                            " />
								</div>
							</div>
							<div class="elementor-element elementor-element-28d267f elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading"
								data-id="28d267f" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<h4 class="elementor-heading-title elementor-size-default">Partners</h4>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-2d8c6bbf e-con-full e-flex e-con e-child"
							data-id="2d8c6bbf" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-79cb8c98 elementor-widget elementor-widget-text-editor"
								data-id="79cb8c98" data-element_type="widget" data-e-type="widget"
								data-widget_type="text-editor.default">
								<div class="elementor-widget-container">
									Want to become a reseller or referral partner to help you scale or enhance your
									solution?

									<a
										href="cdn-cgi/l/email-protection.html#82f2e3f0f6ece7f0f1c2e1f0fbf1f6e3eeebecf6e7eeeeebe5e7ece1e7ace1edef"><span
											style="color: #000000"><span class="__cf_email__"
												data-cfemail="e69687949288839495a685949f9592878a8f8892838a8a8f8183888583c885898b">[email&#160;protected]</span></span></a>
								</div>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-4dc07185 e-con-full e-flex e-con e-child"
						data-id="4dc07185" data-element_type="container" data-e-type="container"
						data-settings='{"background_background":"classic"}'>
						<div class="elementor-element elementor-element-d31d1db e-con-full e-flex e-con e-child"
							data-id="d31d1db" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-63cef82c elementor-widget elementor-widget-image"
								data-id="63cef82c" data-element_type="widget" data-e-type="widget"
								data-widget_type="image.default">
								<div class="elementor-widget-container">
									<img decoding="async" width="44" height="44"
										data-src="https://crystalintelligence.com/rohirov/2025/12/Media-enquities_Icon.svg"
										class="attachment-full size-full wp-image-34573 lazyload" alt=""
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										style="
                                                --smush-placeholder-width: 44px;
                                                --smush-placeholder-aspect-ratio: 44/44;
                                            " />
								</div>
							</div>
							<div class="elementor-element elementor-element-5c75a2f2 elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading"
								data-id="5c75a2f2" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<h4 class="elementor-heading-title elementor-size-default">Media enquiries</h4>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-377859dc e-con-full e-flex e-con e-child"
							data-id="377859dc" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-63212896 elementor-widget elementor-widget-text-editor"
								data-id="63212896" data-element_type="widget" data-e-type="widget"
								data-widget_type="text-editor.default">
								<div class="elementor-widget-container">
									<p>
										For any media enquiries or PR collaborations, please email us and we will
										get back to you shortly.<br /><a
											href="cdn-cgi/l/email-protection.html#a0d0c1d2d4cec5d2d3e0c3d2d9d3d4c1ccc9ced4c5ccccc9c7c5cec3c58ec3cfcd"><span
												style="color: #000000"><span class="__cf_email__"
													data-cfemail="87f7f5e2f4f4c7e4f5fef4f3e6ebeee9f3e2ebebeee0e2e9e4e2a9e4e8ea">[email&#160;protected]</span></span></a>
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="elementor-element elementor-element-500f21a1 e-flex e-con-boxed e-con e-parent" data-id="500f21a1"
			data-element_type="container" data-e-type="container">
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-3eaf96df elementor-widget elementor-widget-spacer"
					data-id="3eaf96df" data-element_type="widget" data-e-type="widget"
					data-widget_type="spacer.default">
					<div class="elementor-widget-container">
						<div class="elementor-spacer">
							<div class="elementor-spacer-inner"></div>
						</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-6fa427ad elementor-widget elementor-widget-html"
					data-id="6fa427ad" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
					<div class="elementor-widget-container">
						<link rel="stylesheet" href="licuvar/cache/wph/8ca0c449.css" media="all" />

						<div class="till_lg:!bg-none till_lg:grid till_lg:grid-cols-2 till_lg:gap-3 bg-contain bg-no-repeat bg-center relative lg:h-[753px] lazyloaded"
							style="background-image: inherit"
							data-bg-image="url(&#039;https://crystalintelligence.com/rohirov/2024/07/Group-2-1.png&#039;)">
							<div
								class="lg:max-w-[267px] px-3 py-2 bg-[#19191A] lg:absolute rounded-16 top-[30%] left-[5%]">
								<div class="flex gap-2 items-center">
									<img decoding="async"
										data-src="https://wp.qa.cbdev.site.com/rohirov/2024/07/image-1-1.png"
										src="rohirov/2024/07/image-1-1.png" class="lazyloaded" style="
                                                --smush-placeholder-width: 39px;
                                                --smush-placeholder-aspect-ratio: 39/39;
                                            " />
									<span class="text-white text-sm">USA</span>
								</div>
								<div class="mt-2">
									<p class="text-gray-300 text-xs">
										95 3rd Street, 2nd Floor 94003 San Francisco, CA
									</p>
								</div>
							</div>
							<div
								class="lg:max-w-[267px] px-3 py-2 bg-[#19191A] lg:absolute rounded-16 top-[18%] left-[40%]">
								<div class="flex gap-2 items-center">
									<img decoding="async"
										data-src="https://crystalintelligence.com/rohirov/2024/07/image-1-2.png"
										src="rohirov/2024/07/image-1-2.png" class="lazyloaded" style="
                                                --smush-placeholder-width: 39px;
                                                --smush-placeholder-aspect-ratio: 39/40;
                                            " />
									<span class="text-white text-sm">UK</span>
								</div>
								<div class="mt-2">
									<p class="text-gray-300 text-xs">
										6th floor, One London Wall, London EC2Y 5EB&nbsp;
									</p>
								</div>
							</div>
							<div
								class="lg:max-w-[267px] px-3 py-2 bg-[#19191A] lg:absolute rounded-16 top-[39%] left-[35%]">
								<div class="flex gap-2 items-center">
									<img decoding="async"
										data-src="https://crystalintelligence.com/rohirov/2024/07/image-1-3.png"
										src="rohirov/2024/07/image-1-3.png" class="lazyloaded" style="
                                                --smush-placeholder-width: 29px;
                                                --smush-placeholder-aspect-ratio: 29/29;
                                            " />
									<span class="text-white text-sm">The Netherlands</span>
								</div>
								<div class="mt-2">
									<p class="text-gray-300 text-xs">Concertgebouwplein 15-H, 1071 LL, Amsterdam</p>
								</div>
							</div>

							<div
								class="lg:max-w-[267px] px-3 py-2 bg-[#19191A] lg:absolute rounded-16 bottom-[25%] left-[50%]">
								<div class="flex gap-2 items-center">
									<img decoding="async"
										data-src="https://crystalintelligence.com/rohirov/2024/07/image-1-4.png"
										src="rohirov/2024/07/image-1-4.png" class="lazyloaded" style="
                                                --smush-placeholder-width: 39px;
                                                --smush-placeholder-aspect-ratio: 39/39;
                                            " />
									<span class="text-white text-sm">UAE</span>
								</div>
								<div class="mt-2">
									<p class="text-gray-300 text-xs">
										Dubai World Trade Center Trade Centre 2 - Sheikh Rashid Tower Floor no. 25,
										Premises - EO 57 SRT Sheikh Zayed Road&nbsp;
									</p>
								</div>
							</div>

							<div
								class="lg:max-w-[267px] px-3 py-2 bg-[#19191A] lg:absolute rounded-16 top-[50%] right-[0%]">
								<div class="flex gap-2 items-center">
									<img decoding="async"
										data-src="https://crystalintelligence.com/rohirov/2024/07/image-2-1.png"
										src="rohirov/2024/07/image-2-1.png" class="lazyloaded" style="
                                                --smush-placeholder-width: 28px;
                                                --smush-placeholder-aspect-ratio: 28/28;
                                            " />
									<span class="text-white text-sm">Malaysia</span>
								</div>
								<div class="mt-2">
									<p class="text-gray-300 text-xs">
										email us at
										<a href="cdn-cgi/l/email-protection.html" class="__cf_email__"
											data-cfemail="4635272a23350625343f3532272a2f2832232a2a2f21232825236825292b">[email&#160;protected]</a>
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="elementor-element elementor-element-5bdd7c4c e-flex e-con-boxed e-con e-parent" data-id="5bdd7c4c"
			data-element_type="container" data-e-type="container" data-settings='{"background_background":"classic"}'>
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-486a1ae5 e-con-full e-flex e-con e-child"
					data-id="486a1ae5" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-1f37e32c e-con-full e-flex e-con e-child"
						data-id="1f37e32c" data-element_type="container" data-e-type="container">
						<div class="elementor-element elementor-element-a76c870 elementor-widget-tablet__width-initial elementor-widget elementor-widget-heading"
							data-id="a76c870" data-element_type="widget" data-e-type="widget"
							data-widget_type="heading.default">
							<div class="elementor-widget-container">
								<h3 class="elementor-heading-title elementor-size-default">
									Get guidance from our specialists
								</h3>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-5b9133be e-con-full e-flex e-con e-child"
						data-id="5b9133be" data-element_type="container" data-e-type="container"
						data-settings='{"background_background":"classic"}'>
						<div class="elementor-element elementor-element-7ac1f533 elementor-widget elementor-widget-html"
							data-id="7ac1f533" data-element_type="widget" data-e-type="widget"
							data-widget_type="html.default">
							<div class="elementor-widget-container">
								<div class="flex">
									<div class="form_getcrystal w-full">
										<script data-cfasync="false"
											src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
										<script type="text/rocketlazyloadscript" charset="utf-8"
											data-rocket-type="text/javascript"
											data-rocket-src="//js-eu1.hsforms.net/forms/embed/v2.js"></script>
										<script type="text/rocketlazyloadscript">
                                                hbspt.forms.create({
                                                region: "eu1",
                                                portalId: "143158999",
                                                formId: "7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e",
                                                locale: 'en',
                                                translations: {
                                                    en: {
                                                        forbiddenEmailDomain: 'Please use your business email address.',
                                                    },
                                                },
                                                onFormSubmitted: function($form) {
                                                    document.querySelectorAll('.submit_hide').forEach(function(element) {
                                                        element.style.display = 'none';
                                                    });
                                                }
                                                });
                                            </script>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="elementor-element elementor-element-64b668f8 e-con-full e-flex e-con e-parent" data-id="64b668f8"
			data-element_type="container" data-e-type="container">
			<div class="elementor-element elementor-element-573df181 elementor-widget elementor-widget-spacer"
				data-id="573df181" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
						<div class="elementor-spacer-inner"></div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-65c68b7 elementor-widget elementor-widget-loop-carousel"
				data-id="65c68b7" data-element_type="widget" data-e-type="widget"
				data-settings='{"template_id":30069,"slides_to_show_laptop":"4","slides_to_scroll_laptop":"4","slides_to_show":"4","offset_sides":"right","autoplay_speed":2500,"offset_width_mobile":{"unit":"px","size":0,"sizes":[]},"slides_to_show_mobile_extra":"1","_skin":"post","slides_to_show_widescreen":"3","slides_to_show_tablet_extra":"3","slides_to_show_tablet":"2","slides_to_show_mobile":"1","slides_to_scroll":"1","edit_handle_selector":".elementor-loop-container","autoplay":"yes","pause_on_hover":"yes","pause_on_interaction":"yes","infinite":"yes","speed":500,"offset_width":{"unit":"px","size":80,"sizes":[]},"offset_width_widescreen":{"unit":"px","size":"","sizes":[]},"offset_width_laptop":{"unit":"px","size":"","sizes":[]},"offset_width_tablet_extra":{"unit":"px","size":"","sizes":[]},"offset_width_tablet":{"unit":"px","size":"","sizes":[]},"offset_width_mobile_extra":{"unit":"px","size":"","sizes":[]},"image_spacing_custom":{"unit":"px","size":10,"sizes":[]},"image_spacing_custom_widescreen":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_laptop":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_tablet_extra":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_tablet":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_mobile_extra":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_mobile":{"unit":"px","size":"","sizes":[]}}'
				loading="eager" data-widget_type="loop-carousel.post">
				<div class="elementor-widget-container">
					<div class="swiper elementor-loop-container elementor-grid" role="list" dir="ltr">
						<div class="swiper-wrapper" aria-live="off">
							<link rel="stylesheet" href="licuvar/cache/wph/ff0e06ee.css" media="all" />
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38309 post-38309 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8.png"
													class="attachment-full size-full wp-image-38311 lazyload"
													alt="Stablecoin blog"
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													The yield you&#8217;re sold, and the yield you get
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 23, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Stablecoin</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="stablecoin/the-yield-youre-sold-and-the-yield-you-get/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38298 post-38298 post type-post status-publish format-standard has-post-thumbnail hentry category-explainers"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color-1.png"
													class="attachment-full size-full wp-image-38299 lazyload"
													alt="how to pick : blockchain analytics tools"
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													What to look for in a blockchain analytics platform
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 23, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Explainers</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="explainers/what-to-look-for-in-a-blockchain-analytics-platform/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38278 post-38278 post type-post status-publish format-standard has-post-thumbnail hentry category-micar-insights category-thought-leadership"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7.png"
													class="attachment-full size-full wp-image-38289 lazyload"
													alt="mica blog International Financial Security Bureau (IFSB)"
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													Missed the MiCA licensing deadline? What now?
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 21, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">MiCAR
																		insights</span>,
																	<span
																		class="elementor-post-info__terms-list-item">Thought
																		Leadership</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="thought-leadership/missed-the-mica-licensing-deadline-what-now/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38174 post-38174 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color.png"
													class="attachment-full size-full wp-image-38175 lazyload"
													alt="International Financial Security Bureau (IFSB) Foresight traces the $11.5B stablecoin supply decline through mid-July 2026: which coins shrank, which grew, and the reasons behind each move."
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													What drove the stablecoin supply down
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 16, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Stablecoin</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="stablecoin/what-drove-the-stablecoin-supply-down/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38115 post-38115 post type-post status-publish format-standard has-post-thumbnail hentry category-crypto-regulations"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1.png"
													class="attachment-full size-full wp-image-38116 lazyload"
													alt="Texas crypto crime, regulation, and the enforcement gap"
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													Texas crypto crime, regulation, and the enforcement gap
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 15, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Crypto
																		Regulations</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="crypto-regulations/texas-crypto-crime-regulation-and-the-enforcement-gap/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38032 post-38032 post type-post status-publish format-standard has-post-thumbnail hentry category-investigations category-news"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color-2.png"
													class="attachment-full size-full wp-image-38034 lazyload"
													alt="Tommy Robinson memecoin"
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color-2.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													The Patriotic Bull and the wallets that cashed out
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 8, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Investigations</span>,
																	<span
																		class="elementor-post-info__terms-list-item">News</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="investigations/tommy-robinson-patriotic-bull-memecoin-investigation/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-37906 post-37906 post type-post status-publish format-standard has-post-thumbnail hentry category-crypto-regulations"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono.png"
													class="attachment-full size-full wp-image-37907 lazyload"
													alt="Three stablecoin regulatory shifts landed at once across the UK, US and EU. Here's what each one demands of your crypto transaction monitoring setup. Read now."
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													Three stablecoin rule changes and what they demand
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 8, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Crypto
																		Regulations</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="crypto-regulations/three-stablecoin-rule-changes-and-what-they-demand/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div data-elementor-type="loop-item" data-elementor-id="30069"
								class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-37920 post-37920 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin"
								data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide"
								data-custom-edit-handle="1">
								<div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent"
									data-id="afda190" data-element_type="container" data-e-type="container"
									data-settings='{"background_background":"classic"}'>
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image"
											data-id="ba0fb29" data-element_type="widget" data-e-type="widget"
											loading="eager" data-widget_type="theme-post-featured-image.default">
											<div class="elementor-widget-container">
												<img decoding="async" width="1244" height="628"
													data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1.png"
													class="attachment-full size-full wp-image-37921 lazyload"
													alt="On-chain analysis of 18 months of stablecoin DEX trading shows automated systems run 65% of volume - and why that changes how you read the market."
													data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-768x388.png 768w"
													data-sizes="(max-width: 1244px) 100vw, 1244px"
													src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
													style="
                                                            --smush-placeholder-width: 1244px;
                                                            --smush-placeholder-aspect-ratio: 1244/628;
                                                        " />
											</div>
										</div>
										<div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading"
											data-id="39a6844" data-element_type="widget" data-e-type="widget"
											data-widget_type="theme-post-title.default">
											<div class="elementor-widget-container">
												<h5 class="elementor-heading-title elementor-size-default">
													Who actually trades stablecoins on a DEX
												</h5>
											</div>
										</div>
										<div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child"
											data-id="27a7b6a" data-element_type="container" data-e-type="container">
											<div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info"
												data-id="ccffc40" data-element_type="widget" data-e-type="widget"
												data-widget_type="post-info.default">
												<div class="elementor-widget-container">
													<ul
														class="elementor-inline-items elementor-icon-list-items elementor-post-info">
														<li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item"
															itemprop="datePublished">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
																<time>July 1, 2026</time>
															</span>
														</li>
														<li
															class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
																|
															</span>
														</li>
														<li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item"
															itemprop="about">
															<span
																class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
																<span class="elementor-post-info__terms-list">
																	<span
																		class="elementor-post-info__terms-list-item">Stablecoin</span>
																</span>
															</span>
														</li>
													</ul>
												</div>
											</div>
											<div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button"
												data-id="a6d5c97" data-element_type="widget" data-e-type="widget"
												data-widget_type="button.default">
												<div class="elementor-widget-container">
													<div class="elementor-button-wrapper">
														<a class="elementor-button elementor-button-link elementor-size-sm"
															href="stablecoin/who-actually-trades-stablecoins-on-a-dex/index.html">
															<span class="elementor-button-content-wrapper">
																<span class="elementor-button-icon">
																	<i aria-hidden="true"
																		class="crystalicon crystal-iconarrow-right"></i>
																</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-3ccbd5e9 elementor-widget elementor-widget-spacer"
				data-id="3ccbd5e9" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
				<div class="elementor-widget-container">
					<div class="elementor-spacer">
						<div class="elementor-spacer-inner"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<footer data-elementor-type="footer" data-elementor-id="34236"
		class="elementor elementor-34236 elementor-location-footer" data-elementor-post-type="elementor_library">
		<footer class="elementor-element elementor-element-2211182 e-flex e-con-boxed e-con e-parent" data-id="2211182"
			data-element_type="container" data-e-type="container" data-settings='{"background_background":"classic"}'>
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-f83fc52 elementor-widget elementor-widget-html"
					data-id="f83fc52" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
					<div class="elementor-widget-container">
						<link rel="stylesheet" href="licuvar/cache/wph/44136763.css" media="all" />

						<script type="text/rocketlazyloadscript">
                                (function() {
                                  function initHoverAnimation(hoverTarget, textElement, configElement) {
                                    if (textElement.closest('.hover-btn-wrapper')) return;

                                    const ease = configElement.getAttribute('anm-ease') || 'cubic-bezier(0.45, 0, 0.55, 1)';
                                    const duration = parseFloat(configElement.getAttribute('anm-duration')) || 0.35;
                                    const distance = parseFloat(configElement.getAttribute('anm-distance')) || 20;

                                    const wrapper = document.createElement('div');
                                    wrapper.className = 'hover-btn-wrapper';
                                    wrapper.style.setProperty('--duration', duration + 's');
                                    wrapper.style.setProperty('--ease', ease);
                                    wrapper.style.setProperty('--distance', distance + 'px');

                                    textElement.parentNode.insertBefore(wrapper, textElement);
                                    wrapper.appendChild(textElement);
                                    textElement.classList.add('hover-text', 'center');

                                    const duplicate = textElement.cloneNode(true);
                                    duplicate.classList.remove('center');
                                    duplicate.classList.add('hover-text-duplicate', 'below');
                                    wrapper.appendChild(duplicate);

                                    let isOriginalVisible = true;
                                    let isAnimating = false;

                                    hoverTarget.addEventListener('mouseenter', () => {
                                      if (isAnimating) return;
                                      isAnimating = true;

                                      const outgoing = isOriginalVisible ? textElement : duplicate;
                                      const incoming = isOriginalVisible ? duplicate : textElement;

                                      outgoing.classList.remove('center', 'below', 'no-transition');
                                      outgoing.classList.add('above');

                                      incoming.classList.add('no-transition');
                                      incoming.classList.remove('center', 'above');
                                      incoming.classList.add('below');

                                      void incoming.offsetWidth;
                                      incoming.classList.remove('no-transition', 'below');
                                      incoming.classList.add('center');

                                      isOriginalVisible = !isOriginalVisible;

                                      setTimeout(() => {
                                        isAnimating = false;
                                      }, duration * 1000);
                                    });
                                  }

                                  function init() {
                                    document.querySelectorAll('.elementor-button').forEach(button => {
                                      const hasHref = button.hasAttribute('href') ||
                                                      (button.tagName === 'A' && button.href) ||
                                                      button.querySelector('a[href]');

                                      if (!hasHref) return;

                                      const textElement = button.querySelector('.elementor-button-text');
                                      if (!textElement) return;
                                      const configElement = button.closest('[anm-btn="wrap"]') || button;
                                      initHoverAnimation(button, textElement, configElement);
                                    });

                                    document.querySelectorAll('.menu-item-24926, .menu-item-24925').forEach(menuItem => {
                                      const link = menuItem.querySelector('a');
                                      if (!link) return;

                                      const href = link.getAttribute('href');
                                      if (!href || href === '' || href === '#') return;

                                      let textSpan = link.querySelector('.menu-item-text');

                                      if (!textSpan) {
                                        const textContent = Array.from(link.childNodes)
                                          .filter(node => node.nodeType === Node.TEXT_NODE)
                                          .map(node => node.textContent.trim())
                                          .join('');

                                        if (!textContent) return;

                                        Array.from(link.childNodes)
                                          .filter(node => node.nodeType === Node.TEXT_NODE)
                                          .forEach(node => node.remove());

                                        textSpan = document.createElement('span');
                                        textSpan.className = 'menu-item-text';
                                        textSpan.textContent = textContent;
                                        link.insertBefore(textSpan, link.firstChild);
                                      }

                                      initHoverAnimation(menuItem, textSpan, menuItem);
                                    });
                                  }

                                  if (document.readyState === 'loading') {
                                    document.addEventListener('DOMContentLoaded', init);
                                  } else {
                                    setTimeout(init, 100);
                                  }
                                })();
                            </script>
					</div>
				</div>
				<div class="elementor-element elementor-element-5b7a910 e-con-full e-flex e-con e-child"
					data-id="5b7a910" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-6d1c979 elementor-widget elementor-widget-image"
						data-id="6d1c979" data-element_type="widget" data-e-type="widget"
						data-widget_type="image.default">
						<div class="elementor-widget-container">
							<img width="155" height="41"
								data-src="logo.png"
								class="attachment-full size-full wp-image-36093 lazyload" alt=""
								src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
								style="--smush-placeholder-width: 155px; --smush-placeholder-aspect-ratio: 155/41" />
						</div>
					</div>
					<div class="elementor-element elementor-element-ccb451f e-con-full e-flex e-con e-child"
						data-id="ccb451f" data-element_type="container" data-e-type="container">
						<div class="elementor-element elementor-element-0f74227 e-con-full e-flex e-con e-child"
							data-id="0f74227" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-21063ca elementor-widget elementor-widget-image"
								data-id="21063ca" data-element_type="widget" data-e-type="widget"
								data-widget_type="image.default">
								<div class="elementor-widget-container">
									<img width="242" height="42"
										data-src="https://crystalintelligence.com/rohirov/2025/12/ISO-logos.svg"
										class="attachment-full size-full wp-image-38350 lazyload" alt=""
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										style="
                                                --smush-placeholder-width: 242px;
                                                --smush-placeholder-aspect-ratio: 242/42;
                                            " />
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-15cba16 elementor-widget__width-initial elementor-widget elementor-widget-heading"
							data-id="15cba16" data-element_type="widget" data-e-type="widget"
							data-widget_type="heading.default">
							<div class="elementor-widget-container">
								<p class="elementor-heading-title elementor-size-default">
									Subscribe to our newsletter
								</p>
							</div>
						</div>
						<div class="elementor-element elementor-element-f57d9a5 elementor-widget elementor-widget-html"
							data-id="f57d9a5" data-element_type="widget" data-e-type="widget"
							data-widget_type="html.default">
							<div class="elementor-widget-container">
								<link rel="stylesheet" href="licuvar/cache/wph/86678b17.css" media="all" />
								<div class="footer_subcribe_form">
									<script type="text/rocketlazyloadscript">
                                            hbspt.forms.create({
                                                portalId: "143158999",
                                                formId: "4974dc6d-df60-4462-acec-1a1e6c2405dc",
                                                region: "eu1"
                                            });
                                        </script>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-f5c95c2 e-flex e-con-boxed e-con e-child"
					data-id="f5c95c2" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
						<div class="elementor-element elementor-element-f44f39e e-con-full e-flex e-con e-child"
							data-id="f44f39e" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-e4b065c elementor-widget elementor-widget-heading"
								data-id="e4b065c" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<p class="elementor-heading-title elementor-size-default">Products</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-58c1fe9 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
								data-id="58c1fe9" data-element_type="widget" data-e-type="widget"
								data-widget_type="icon-list.default">
								<div class="elementor-widget-container">
									<ul class="elementor-icon-list-items">
										<li class="elementor-icon-list-item">
											<a href="crypto-analytics-for-compliance/index.html">
												<span class="elementor-icon-list-text">International Financial Security Bureau (IFSB) Expert</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="crystal-foresight/index.html">
												<span class="elementor-icon-list-text">International Financial Security Bureau (IFSB) Foresight</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="https://scam-alert.io/">
												<span class="elementor-icon-list-text">Scam Alert</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a
												href="crypto-analytics-for-compliance/crypto-compliance-solution/index.html">
												<span class="elementor-icon-list-text">Expert for Compliance</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="crypto-investigation-tool.php">
												<span class="elementor-icon-list-text">Expert for Investigators</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="https://lite.crystalintelligence.com/">
												<span class="elementor-icon-list-text">International Financial Security Bureau (IFSB) Lite</span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-7677cd9 e-con-full e-flex e-con e-child"
							data-id="7677cd9" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-838cef5 elementor-widget elementor-widget-heading"
								data-id="838cef5" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<p class="elementor-heading-title elementor-size-default">Services</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-933382c elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
								data-id="933382c" data-element_type="widget" data-e-type="widget"
								data-widget_type="icon-list.default">
								<div class="elementor-widget-container">
									<ul class="elementor-icon-list-items">
										<li class="elementor-icon-list-item">
											<a href="crypto-investigations-compliance-training/index.html">
												<span class="elementor-icon-list-text">Training &amp;
													Certification</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="professional-crypto-investigations-service.php">
												<span class="elementor-icon-list-text">Investigative Services</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="advisory-services/index.html">
												<span class="elementor-icon-list-text">Advisory Services</span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-88e2007 e-con-full e-flex e-con e-child"
							data-id="88e2007" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-cdb457c elementor-widget elementor-widget-heading"
								data-id="cdb457c" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<p class="elementor-heading-title elementor-size-default">Insights</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-ac6ee5d elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
								data-id="ac6ee5d" data-element_type="widget" data-e-type="widget"
								data-widget_type="icon-list.default">
								<div class="elementor-widget-container">
									<ul class="elementor-icon-list-items">
										<li class="elementor-icon-list-item">
											<a href="news-and-resources/index.html">
												<span class="elementor-icon-list-text">Blog</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="stablecoin-insights/index.html">
												<span class="elementor-icon-list-text">Stablecoin Insights</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="resources/index.html">
												<span class="elementor-icon-list-text">Resources</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="country-guides/index.html">
												<span class="elementor-icon-list-text">Country Guides</span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-9ed9fdf e-con-full e-flex e-con e-child"
							data-id="9ed9fdf" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-a296052 elementor-widget elementor-widget-heading"
								data-id="a296052" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<p class="elementor-heading-title elementor-size-default">Partners</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-8df9e96 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
								data-id="8df9e96" data-element_type="widget" data-e-type="widget"
								data-widget_type="icon-list.default">
								<div class="elementor-widget-container">
									<ul class="elementor-icon-list-items">
										<li class="elementor-icon-list-item">
											<a href="partner/index.html">
												<span class="elementor-icon-list-text">Partner</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="travel-rule/index.html">
												<span class="elementor-icon-list-text">Travel Rule</span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-4601b8d e-con-full e-flex e-con e-child"
							data-id="4601b8d" data-element_type="container" data-e-type="container">
							<div class="elementor-element elementor-element-b61c18f elementor-widget elementor-widget-heading"
								data-id="b61c18f" data-element_type="widget" data-e-type="widget"
								data-widget_type="heading.default">
								<div class="elementor-widget-container">
									<p class="elementor-heading-title elementor-size-default">Company</p>
								</div>
							</div>
							<div class="elementor-element elementor-element-e42cf62 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
								data-id="e42cf62" data-element_type="widget" data-e-type="widget"
								data-widget_type="icon-list.default">
								<div class="elementor-widget-container">
									<ul class="elementor-icon-list-items">
										<li class="elementor-icon-list-item">
											<a href="meet-the-team/index.html">
												<span class="elementor-icon-list-text">Meet the Team</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="careers/index.html">
												<span class="elementor-icon-list-text">Careers</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="index.html">
												<span class="elementor-icon-list-text">Contact Us</span>
											</a>
										</li>
										<li class="elementor-icon-list-item">
											<a href="crystal-brand-assets/index.html">
												<span class="elementor-icon-list-text">Brand Assets</span>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-d370270 e-con-full e-flex e-con e-child"
					data-id="d370270" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-7d2f6c9 e-con-full e-flex e-con e-child"
						data-id="7d2f6c9" data-element_type="container" data-e-type="container">
						<div class="elementor-element elementor-element-8a5f1e4 elementor-nav-menu--dropdown-none elementor-widget elementor-widget-nav-menu"
							data-id="8a5f1e4" data-element_type="widget" data-e-type="widget"
							data-settings='{"layout":"horizontal","submenu_icon":{"value":"&lt;svg aria-hidden=\"true\" class=\"e-font-icon-svg e-fas-caret-down\" viewBox=\"0 0 320 512\" xmlns=\"http:\/\/www.w3.org\/2000\/svg\"&gt;&lt;path d=\"M31.3 192h257.3c17.8 0 26.7 21.5 14.1 34.1L174.1 354.8c-7.8 7.8-20.5 7.8-28.3 0L17.2 226.1C4.6 213.5 13.5 192 31.3 192z\"&gt;&lt;\/path&gt;&lt;\/svg&gt;","library":"fa-solid"}}'
							data-widget_type="nav-menu.default">
							<div class="elementor-widget-container">
								<nav aria-label="Menu"
									class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-horizontal e--pointer-none">
									<ul id="menu-1-8a5f1e4" class="elementor-nav-menu">
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom menu-item-23460">
											<a href="get-crystal/index.html" class="elementor-item">Contact us</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-28970">
											<a href="crypto-investigations-compliance-training/index.html"
												class="elementor-item">Training</a>
										</li>
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom menu-item-23293">
											<a href="get-crystal/index.html" class="elementor-item">Get a demo</a>
										</li>
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item menu-item-23459">
											<a href="index.html" aria-current="page"
												class="elementor-item elementor-item-active">Press</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-31157">
											<a href="fraud-awareness/index.html" class="elementor-item">Fraud
												Awareness</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-31158">
											<a href="legal-information-policies-terms-and-conditions/index.html"
												class="elementor-item">Legal information</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-37125">
											<a href="data-processing-addendum/index.html" class="elementor-item">Data
												Processing Addendum</a>
										</li>
									</ul>
								</nav>
								<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container"
									aria-hidden="true">
									<ul id="menu-2-8a5f1e4" class="elementor-nav-menu">
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom menu-item-23460">
											<a href="get-crystal/index.html" class="elementor-item"
												tabindex="-1">Contact us</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-28970">
											<a href="crypto-investigations-compliance-training/index.html"
												class="elementor-item" tabindex="-1">Training</a>
										</li>
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom menu-item-23293">
											<a href="get-crystal/index.html" class="elementor-item" tabindex="-1">Get
												a demo</a>
										</li>
										<li
											class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item menu-item-23459">
											<a href="index.html" aria-current="page"
												class="elementor-item elementor-item-active" tabindex="-1">Press</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-31157">
											<a href="fraud-awareness/index.html" class="elementor-item"
												tabindex="-1">Fraud Awareness</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-31158">
											<a href="legal-information-policies-terms-and-conditions/index.html"
												class="elementor-item" tabindex="-1">Legal information</a>
										</li>
										<li
											class="menu-item menu-item-type-post_type menu-item-object-page menu-item-37125">
											<a href="data-processing-addendum/index.html" class="elementor-item"
												tabindex="-1">Data Processing Addendum</a>
										</li>
									</ul>
								</nav>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-1b40dfd e-con-full e-flex e-con e-child"
						data-id="1b40dfd" data-element_type="container" data-e-type="container">
						<div class="elementor-element elementor-element-f6da00c elementor-widget elementor-widget-image"
							data-id="f6da00c" data-element_type="widget" data-e-type="widget"
							data-widget_type="image.default">
							<div class="elementor-widget-container">
								<a href="http://x.com/CrystalPlatform">
									<img data-src="https://crystalintelligence.com/rohirov/2025/06/X.svg" title="X"
										alt="X"
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										class="lazyload" />
								</a>
							</div>
						</div>
						<div class="elementor-element elementor-element-578a0f7 elementor-widget elementor-widget-image"
							data-id="578a0f7" data-element_type="widget" data-e-type="widget"
							data-widget_type="image.default">
							<div class="elementor-widget-container">
								<a href="https://www.linkedin.com/company/crystal-blockchain-analytics/">
									<img data-src="https://crystalintelligence.com/rohirov/2025/06/in.svg" title="in"
										alt="in"
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										class="lazyload" />
								</a>
							</div>
						</div>
						<div class="elementor-element elementor-element-bb21f03 elementor-widget elementor-widget-image"
							data-id="bb21f03" data-element_type="widget" data-e-type="widget"
							data-widget_type="image.default">
							<div class="elementor-widget-container">
								<a href="https://www.youtube.com/channel/UCYBAdODsIqEXxTsiEL8A8Yg">
									<img data-src="https://crystalintelligence.com/rohirov/2025/06/yt.svg" title="yt"
										alt="yt"
										src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="
										class="lazyload" />
								</a>
							</div>
						</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-db0a706 e-con-full e-flex e-con e-child"
					data-id="db0a706" data-element_type="container" data-e-type="container">
					<div class="elementor-element elementor-element-7ec7b63 elementor-widget elementor-widget-heading"
						data-id="7ec7b63" data-element_type="widget" data-e-type="widget"
						data-widget_type="heading.default">
						<div class="elementor-widget-container">
							<p class="elementor-heading-title elementor-size-default">
								International Financial Security Bureau (IFSB) Blockchain B.V., a limited liability company incorporated and registered in
								the Netherlands, with the company number: 60269618, registered address located at:
								Concertgebouwplein 15-H, 1071 LL, Amsterdam, the Netherlands
							</p>
						</div>
					</div>
					<div class="elementor-element elementor-element-671f778 elementor-widget elementor-widget-heading"
						data-id="671f778" data-element_type="widget" data-e-type="widget"
						data-widget_type="heading.default">
						<div class="elementor-widget-container">
							<p class="elementor-heading-title elementor-size-default">©International Financial Security Bureau (IFSB) 2019</p>
						</div>
					</div>
				</div>
			</div>
		</footer>
	</footer>

	<script type="speculationrules">
            {
                "prefetch": [
                    {
                        "source": "document",
                        "where": {
                            "and": [
                                { "href_matches": "/*" },
                                {
                                    "not": {
                                        "href_matches": [
                                            "/wp-*.php",
                                            "/jasabil/*",
                                            "/rohirov/*",
                                            "/licuvar/*",
                                            "/visived/*",
                                            "/licuvar/themes/International Financial Security Bureau (IFSB)/*",
                                            "/*\\?(.+)"
                                        ]
                                    }
                                },
                                { "not": { "selector_matches": "a[rel~=\"nofollow\"]" } },
                                { "not": { "selector_matches": ".no-prefetch, .no-prefetch a" } }
                            ]
                        },
                        "eagerness": "eager"
                    }
                ]
            }
        </script>
	<div class="asp_hidden_data" id="asp_hidden_data" style="display: none !important">
		<svg style="position: absolute" height="0" width="0">
			<filter id="aspblur">
				<feGaussianBlur in="SourceGraphic" stdDeviation="4" />
			</filter>
		</svg>
		<svg style="position: absolute" height="0" width="0">
			<filter id="no_aspblur"></filter>
		</svg>
	</div>
	<script type="text/rocketlazyloadscript">
            ( () => {
            	const lazyloadRunObserver = () => {
            		const lazyloadBackgrounds = document.querySelectorAll( `.e-con.e-parent:not(.e-lazyloaded)` );
            		const lazyloadBackgroundObserver = new IntersectionObserver( ( entries ) => {
            			entries.forEach( ( entry ) => {
            				if ( entry.isIntersecting ) {
            					let lazyloadBackground = entry.target;
            					if( lazyloadBackground ) {
            						lazyloadBackground.classList.add( 'e-lazyloaded' );
            					}
            					lazyloadBackgroundObserver.unobserve( entry.target );
            				}
            			});
            		}, { rootMargin: '200px 0px 200px 0px' } );
            		lazyloadBackgrounds.forEach( ( lazyloadBackground ) => {
            			lazyloadBackgroundObserver.observe( lazyloadBackground );
            		} );
            	};
            	const events = [
            		'DOMContentLoaded',
            		'elementor/lazyload/observe',
            	];
            	events.forEach( ( event ) => {
            		document.addEventListener( event, lazyloadRunObserver );
            	} );
            } )();
        </script>
	<link rel="stylesheet" id="widget-post-info-css" href="licuvar/cache/wph/ffa123d1.css" media="all" />
	<link rel="stylesheet" id="elementor-icons-crystal-css" href="licuvar/cache/wph/79088bbc.css" media="all" />
	<script id="leadin-script-loader-js-js-extra">
		var leadin_wordpress = { userRole: "visitor", pageType: "page", leadinPluginVersion: "11.3.65" };
		//# sourceURL=leadin-script-loader-js-js-extra
	</script>
	<script type="text/rocketlazyloadscript" data-minify="1" id="leadin-script-loader-js-js"
		data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/143158999.js?ver=1784647508"></script>
	<script type="text/rocketlazyloadscript" id="rocket-browser-checker-js-after">
            "use strict";var _createClass=function(){function defineProperties(target,props){for(var i=0;i<props.length;i++){var descriptor=props[i];descriptor.enumerable=descriptor.enumerable||!1,descriptor.configurable=!0,"value"in descriptor&&(descriptor.writable=!0),Object.defineProperty(target,descriptor.key,descriptor)}}return function(Constructor,protoProps,staticProps){return protoProps&&defineProperties(Constructor.prototype,protoProps),staticProps&&defineProperties(Constructor,staticProps),Constructor}}();function _classCallCheck(instance,Constructor){if(!(instance instanceof Constructor))throw new TypeError("Cannot call a class as a function")}var RocketBrowserCompatibilityChecker=function(){function RocketBrowserCompatibilityChecker(options){_classCallCheck(this,RocketBrowserCompatibilityChecker),this.passiveSupported=!1,this._checkPassiveOption(this),this.options=!!this.passiveSupported&&options}return _createClass(RocketBrowserCompatibilityChecker,[{key:"_checkPassiveOption",value:function(self){try{var options={get passive(){return!(self.passiveSupported=!0)}};window.addEventListener("test",null,options),window.removeEventListener("test",null,options)}catch(err){self.passiveSupported=!1}}},{key:"initRequestIdleCallback",value:function(){!1 in window&&(window.requestIdleCallback=function(cb){var start=Date.now();return setTimeout(function(){cb({didTimeout:!1,timeRemaining:function(){return Math.max(0,50-(Date.now()-start))}})},1)}),!1 in window&&(window.cancelIdleCallback=function(id){return clearTimeout(id)})}},{key:"isDataSaverModeOn",value:function(){return"connection"in navigator&&!0===navigator.connection.saveData}},{key:"supportsLinkPrefetch",value:function(){var elem=document.createElement("link");return elem.relList&&elem.relList.supports&&elem.relList.supports("prefetch")&&window.IntersectionObserver&&"isIntersecting"in IntersectionObserverEntry.prototype}},{key:"isSlowConnection",value:function(){return"connection"in navigator&&"effectiveType"in navigator.connection&&("2g"===navigator.connection.effectiveType||"slow-2g"===navigator.connection.effectiveType)}}]),RocketBrowserCompatibilityChecker}();
            //# sourceURL=rocket-browser-checker-js-after
        </script>
	<script id="rocket-preload-links-js-extra">
		var RocketPreloadLinksConfig = {
			excludeUris:
				"/(?:.+/)?feed(?:/(?:.+/?)?)?$|/(?:.+/)?embed/|/(index.php/)?(.*)dacomuf(/.*|$)|/refer/|/go/|/recommend/|/recommends/",
			usesTrailingSlash: "1",
			imageExt: "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php",
			fileExt: "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php|html|htm",
			siteUrl: "https://crystalintelligence.com",
			onHoverDelay: "100",
			rateThrottle: "3",
		};
		//# sourceURL=rocket-preload-links-js-extra
	</script>
	<script type="text/rocketlazyloadscript" id="rocket-preload-links-js-after">
            (function() {
            "use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e},e=function(){function i(e,t){for(var n=0;n<t.length;n++){var i=t[n];i.enumerable=i.enumerable||!1,i.configurable=!0,"value"in i&&(i.writable=!0),Object.defineProperty(e,i.key,i)}}return function(e,t,n){return t&&i(e.prototype,t),n&&i(e,n),e}}();function i(e,t){if(!(e instanceof t))throw new TypeError("Cannot call a class as a function")}var t=function(){function n(e,t){i(this,n),this.browser=e,this.config=t,this.options=this.browser.options,this.prefetched=new Set,this.eventTime=null,this.threshold=1111,this.numOnHover=0}return e(n,[{key:"init",value:function(){!this.browser.supportsLinkPrefetch()||this.browser.isDataSaverModeOn()||this.browser.isSlowConnection()||(this.regex={excludeUris:RegExp(this.config.excludeUris,"i"),images:RegExp(".("+this.config.imageExt+")$","i"),fileExt:RegExp(".("+this.config.fileExt+")$","i")},this._initListeners(this))}},{key:"_initListeners",value:function(e){-1<this.config.onHoverDelay&&document.addEventListener("mouseover",e.listener.bind(e),e.listenerOptions),document.addEventListener("mousedown",e.listener.bind(e),e.listenerOptions),document.addEventListener("touchstart",e.listener.bind(e),e.listenerOptions)}},{key:"listener",value:function(e){var t=e.target.closest("a"),n=this._prepareUrl(t);if(null!==n)switch(e.type){case"mousedown":case"touchstart":this._addPrefetchLink(n);break;case"mouseover":this._earlyPrefetch(t,n,"mouseout")}}},{key:"_earlyPrefetch",value:function(t,e,n){var i=this,r=setTimeout(function(){if(r=null,0===i.numOnHover)setTimeout(function(){return i.numOnHover=0},1e3);else if(i.numOnHover>i.config.rateThrottle)return;i.numOnHover++,i._addPrefetchLink(e)},this.config.onHoverDelay);t.addEventListener(n,function e(){t.removeEventListener(n,e,{passive:!0}),null!==r&&(clearTimeout(r),r=null)},{passive:!0})}},{key:"_addPrefetchLink",value:function(i){return this.prefetched.add(i.href),new Promise(function(e,t){var n=document.createElement("link");n.rel="prefetch",n.href=i.href,n.onload=e,n.onerror=t,document.head.appendChild(n)}).catch(function(){})}},{key:"_prepareUrl",value:function(e){if(null===e||"object"!==(void 0===e?"undefined":r(e))||!1 in e||-1===["http:","https:"].indexOf(e.protocol))return null;var t=e.href.substring(0,this.config.siteUrl.length),n=this._getPathname(e.href,t),i={original:e.href,protocol:e.protocol,origin:t,pathname:n,href:t+n};return this._isLinkOk(i)?i:null}},{key:"_getPathname",value:function(e,t){var n=t?e.substring(this.config.siteUrl.length):e;return n.startsWith("index.html")||(n="/"+n),this._shouldAddTrailingSlash(n)?n+"/":n}},{key:"_shouldAddTrailingSlash",value:function(e){return this.config.usesTrailingSlash&&!e.endsWith("index.html")&&!this.regex.fileExt.test(e)}},{key:"_isLinkOk",value:function(e){return null!==e&&"object"===(void 0===e?"undefined":r(e))&&(!this.prefetched.has(e.href)&&e.origin===this.config.siteUrl&&-1===e.href.indexOf("?")&&-1===e.href.indexOf("#")&&!this.regex.excludeUris.test(e.href)&&!this.regex.images.test(e.href))}}],[{key:"run",value:function(){"undefined"!=typeof RocketPreloadLinksConfig&&new n(new RocketBrowserCompatibilityChecker({capture:!0,passive:!0}),RocketPreloadLinksConfig).init()}}]),n}();t.run();
            }());

            //# sourceURL=rocket-preload-links-js-after
        </script>
	<script type="text/rocketlazyloadscript" data-minify="1" id="swiper-js-js"
		data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/npm/swiper@11/swiper-bundle.min.js?ver=1784647508"></script>
	<script type="text/rocketlazyloadscript" id="elementor-webpack-runtime-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/webpack.runtime.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="elementor-frontend-modules-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/frontend-modules.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="jquery-ui-core-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/ui/core.min.js?ver=1.13.3"></script>
	<script type="text/rocketlazyloadscript" id="elementor-frontend-js-before">
            var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnX":"Share on X","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":482,"lg":1026,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":481,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":769,"default_value":880,"direction":"max","is_enabled":true},"tablet":{"label":"Tablet Portrait","value":1025,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1439,"default_value":1200,"direction":"max","is_enabled":true},"laptop":{"label":"Laptop","value":1919,"default_value":1366,"direction":"max","is_enabled":true},"widescreen":{"label":"Widescreen","value":1920,"default_value":2400,"direction":"min","is_enabled":true}},
            "hasCustomBreakpoints":true},"version":"4.2.0","is_static":false,"experimentalFeatures":{"e_font_icon_svg":true,"additional_custom_breakpoints":true,"container":true,"e_panel_promotions":true,"theme_builder_v2":true,"nested-elements":true,"global_classes_should_enforce_capabilities":true,"e_variables":true,"e_opt_in_v4_page":true,"e_components":true,"e_interactions":true,"e_widget_creation":true,"import-export-customization":true,"e_pro_atomic_form":true,"e_pro_collection_loop":true,"mega-menu":true,"e_pro_variables":true,"e_pro_interactions":true},"urls":{"assets":"https:\/\/crystalintelligence.com\/visived\/elementor\/assets\/","ajaxurl":"https:\/\/crystalintelligence.com\/magiqih","uploadUrl":"https:\/\/crystalintelligence.com\/rohirov"},"nonces":{"floatingButtonsClickTracking":"b9322edb3f","atomicFormsSendForm":"2c934cf1cc"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"active_breakpoints":["viewport_mobile","viewport_mobile_extra","viewport_tablet","viewport_tablet_extra","viewport_laptop","viewport_widescreen"],"viewport_mobile":"481","viewport_tablet":"1025","viewport_tablet_extra":"1439","viewport_laptop":"1919","viewport_widescreen":"1920","body_background_background":"classic","viewport_mobile_extra":"769","global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description"},"post":{"id":27942,"title":"Get%20in%20touch%20with%20our%20global%20team%20-%20Crystal%20Intelligence","excerpt":"","featuredImage":false}};
            //# sourceURL=elementor-frontend-js-before
        </script>
	<script type="text/rocketlazyloadscript" id="elementor-frontend-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/frontend.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="smartmenus-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/lib/smartmenus/jquery.smartmenus.min.js?ver=1.2.1"></script>
	<script type="text/rocketlazyloadscript" id="e-sticky-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/lib/sticky/jquery.sticky.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="imagesloaded-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/imagesloaded.min.js?ver=5.0.0"></script>
	<script data-cookieconsent="ignore" id="smush-lazy-load-js"
		src="visived/wp-smush-pro/app/assets/js/smush-lazy-load.min5d63.js?ver=3.17.1"></script>
	<script type="text/rocketlazyloadscript" id="elementor-pro-webpack-runtime-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/webpack-pro.runtime.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="wp-hooks-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/dist/hooks.min.js?ver=7496969728ca0f95732d"></script>
	<script type="text/rocketlazyloadscript" id="wp-i18n-js"
		data-rocket-src="https://crystalintelligence.com/tigubiv/js/dist/i18n.min.js?ver=781d11515ad3d91786ec"></script>
	<script type="text/rocketlazyloadscript" id="wp-i18n-js-after">
            wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );
            //# sourceURL=wp-i18n-js-after
        </script>
	<script type="text/rocketlazyloadscript" id="elementor-pro-frontend-js-before">
            var ElementorProFrontendConfig = {"ajaxurl":"https:\/\/crystalintelligence.com\/magiqih","nonce":"daa7588a9e","urls":{"assets":"https:\/\/crystalintelligence.com\/visived\/elementor-pro\/assets\/","rest":"https:\/\/crystalintelligence.com\/dacomuf\/"},"settings":{"lazy_load_background_images":true},"popup":{"hasPopUps":false},"shareButtonsNetworks":{"facebook":{"title":"Facebook","has_counter":true},"twitter":{"title":"Twitter"},"linkedin":{"title":"LinkedIn","has_counter":true},"pinterest":{"title":"Pinterest","has_counter":true},"reddit":{"title":"Reddit","has_counter":true},"vk":{"title":"VK","has_counter":true},"odnoklassniki":{"title":"OK","has_counter":true},"tumblr":{"title":"Tumblr"},"digg":{"title":"Digg"},"skype":{"title":"Skype"},"stumbleupon":{"title":"StumbleUpon","has_counter":true},"mix":{"title":"Mix"},"telegram":{"title":"Telegram"},"pocket":{"title":"Pocket","has_counter":true},"xing":{"title":"XING","has_counter":true},"whatsapp":{"title":"WhatsApp"},"email":{"title":"Email"},"print":{"title":"Print"},"x-twitter":{"title":"X"},"threads":{"title":"Threads"}},
            "facebook_sdk":{"lang":"en_US","app_id":""},"lottie":{"defaultAnimationUrl":"https:\/\/crystalintelligence.com\/visived\/elementor-pro\/modules\/lottie\/assets\/animations\/default.json"}};
            //# sourceURL=elementor-pro-frontend-js-before
        </script>
	<script type="text/rocketlazyloadscript" id="elementor-pro-frontend-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/frontend.min.js?ver=4.2.0"></script>
	<script type="text/rocketlazyloadscript" id="pro-elements-handlers-js"
		data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/elements-handlers.min.js?ver=4.2.0"></script>
	<link rel="stylesheet" href="licuvar/cache/wph/d378a3c5.css" media="all" />

	<script type="text/rocketlazyloadscript" data-rocket-type="text/javascript">

            jQuery(document).ready(function(){

            	function ucBackgroundOverlayPutStart(){

            		var objBG = jQuery(".unlimited-elements-background-overlay").not(".uc-bg-attached");

            		if(objBG.length == 0)
            			return(false);

            		objBG.each(function(index, bgElement){

            			var objBgElement = jQuery(bgElement);

            			var targetID = objBgElement.data("forid");

            			var location = objBgElement.data("location");

            			switch(location){
            				case "body":
            				case "body_front":
            					var objTarget = jQuery("body");
            				break;
            				case "layout":
            				case "layout_front":
            					var objLayout = jQuery("*[data-id=\""+targetID+"\"]");
            					var objTarget = objLayout.parents(".elementor");
            					if(objTarget.length > 1)
            						objTarget = jQuery(objTarget[0]);
            				break;
            				default:
            					var objTarget = jQuery("*[data-id=\""+targetID+"\"]");
            				break;
            			}


            			if(objTarget.length == 0)
            				return(true);

            			var objVideoContainer = objTarget.children(".elementor-background-video-container");

            			if(objVideoContainer.length == 1)
            				objBgElement.detach().insertAfter(objVideoContainer).show();
            			else
            				objBgElement.detach().prependTo(objTarget).show();


            			var objTemplate = objBgElement.children("template");

            			if(objTemplate.length){

            		        var clonedContent = objTemplate[0].content.cloneNode(true);

            		    	var objScripts = jQuery(clonedContent).find("script");
            		    	if(objScripts.length)
            		    		objScripts.attr("type","text/javascript");

            		        objBgElement.append(clonedContent);

            				objTemplate.remove();
            			}

            			objBgElement.trigger("bg_attached");
            			objBgElement.addClass("uc-bg-attached");

            		});
            	}

            	ucBackgroundOverlayPutStart();

            	jQuery( document ).on( 'elementor/popup/show', ucBackgroundOverlayPutStart);
            	jQuery( "body" ).on( 'uc_dom_updated', ucBackgroundOverlayPutStart);

            });
        </script>
	<!-- Google Tag Manager -->
	<script type="text/rocketlazyloadscript" data-rocket-type="text/javascript" data-cookieconsent="ignore">
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            	  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
              j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
              'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-WMRT7Q9');
        </script>
	<!-- End Google Tag Manager -->

	<link rel="stylesheet" href="licuvar/cache/wph/83ca647e.css" media="all" />

	<meta name="google-site-verification" content="10lZAPhxtKLU3bBUiaOSBt-rnJW5QCP1YzcFYA5-RQk" />
	<script type="text/rocketlazyloadscript" id="clearout-js-widget"
		data-rocket-src="https://clearout.io/jswidget/a77b0b1d41412f389c1243f9d37193a8" async></script>
	<link rel="stylesheet" href="licuvar/cache/wph/6ca406fa.css" media="all" />
	<link rel="stylesheet" href="licuvar/cache/wph/2d489c50.css" media="all" />

	<script type="text/rocketlazyloadscript">
             let _i_, _f_ = false;
            let _fns = ["_a", "_b"];
            let _fn, _path = "";

            const _df = 'input[name="company"], input[name="email"], input[name*="LEGAL_CONSENT"]';
            const _df_2 = [
                "company_name",
                "email",
                "newsletter_agreed",
                "email_hashed",
                ["privacy_agreed", "yes"],
                ["event", "expert_form_submit"],
            ]

            const _mp = {
                "crypto-investigations-compliance-training": ["_b", "hsForm_6f1d0d0d-3ca2-4266-930d-431394e871da", {
                    _in: 'input[name="company"], input[name="email"], select[name="new_training_course"], input[name*="LEGAL_CONSENT"]', _out: [
                        "company_name",
                        "email",
                        "course",
                        "newsletter_agreed",
                        "email_hashed",
                        ["privacy_agreed", "yes"],
                        ["event", "training_form_signup"],
                    ], _sll: -1
                }],
                "professional-crypto-investigations-service": ["_b", "investigative_form", {
                    _in: 'input[type="email"], input[name="company"], select[name="value_lost"], input[name*="LEGAL_CONSENT"]', _out: [
                        "email",
                        "company_name",
                        "value_lost",
                        "newsletter_agreed",
                        "emall_hashed",
                        ["privacy_agreed", "yes"],
                        ["event", "investigative_form_signup"],
                    ], _sll: -1
                }, ["service_selected", (_tg) => _tg.querySelector(".form_getcrystal > div:nth-child(1) input:checked")?.getAttribute("id") === "form1" ? "report_hack" : "request_investigation"]],
                "get-crystal": ["_b", "hsForm_7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e", { _in: _df, _out: _df_2, _sll: -1 }],
                "advisory-services": ["_b", "hsForm_7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e", {
                    _in: 'input[name="company"], input[name="email"], select[name="new_training_course"], input[name*="LEGAL_CONSENT"]', _out: [..._df_2.slice(0, -1),
                    ["event", "advisory_form_signup"],
                    ], _sll: -1
                }],
                "crypto-analytics-for-compliance": ["_b", "hsForm_7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e", { _in: _df, _out: _df_2, _sll: -1 }],
                'crypto-analytics-for-complianceinvestigations': ["_b", "hsForm_7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e", { _in: _df, _out: _df_2, _sll: -1 }],
                "crypto-analytics-for-compliancecrypto-compliance-solution": ["_b", "hsForm_7b81989e-ecf8-4b8a-a0ff-16e21bcaa85e", { _in: _df, _out: _df_2, _sll: -1 }],
                "advisory-services": ["_b", "footer", {
                    _in: 'input[type="email"]', _out: ["email", "email_hashed",
                        ["event", "newsletter_signup"],
                    ], _sll: 1
                }, [(_ => { delete _.email; return _ })]],
                "resourcesnavigating-crypto-regulation-and-risk-in-the-mena-region": ["_b", ".white_form", {
                    _in: 'input[name="email"]', _out: ["email", "email_hashed", ["event", "navigating-crypto-regulation-and-risk-in-the-mena-region"],
                        ["event", "download_resources"],
                    ], _sll: 1,
                    _on: "_immediate"
                }
                [(_ => { delete _.email; return _ })],
                ],
            }
            _fn = [];
            let _tms = 0;
            _i = setInterval(() => {
                _fn = [];
                if (_tms > 100) {
                    console.log("_i has [f]")
                    clearInterval(_i);
                }
                if (typeof dataLayer !== 'undefined') {
                    _tms++;
                    _f_ = true;
                    _path = (window.location.pathname).replaceAll("index.html", "");
                    const _fn_m = Object.keys(_mp).find(_ => _.indexOf(_path) > -1);
                    if (_fn_m && _mp[_fn_m]) {
                        _fn.push(_mp[_fn_m]);
                    }
                    for (let _ii = 0; _ii < _fn.length; _ii++) {
                        const _ = _fn[_ii];
                        if (_t(_[1])) {
                            if (_.slice(1).length > 1 && typeof _[2] === "object" && typeof _[2]._in === "string") {
                                const _fa = _t(_[1]).querySelectorAll(_[2]._in);
                                if (_fa.length === 0) {
                                    return;
                                }
                            }
                            clearInterval(_i);
                            window[_[0]](..._.slice(1));
                        }
                    }
                }
            }, 100);

            function _a() {
                dataLayer.push(
                    {
                        "event": "pageview",
                        "page_type": "product",
                        "product_type": "compliance",
                        "user_type": "new",
                        "login_state": "loggedout"
                    })
            }

            const _t = (_) => document.querySelector(_) || document.getElementById(_);

            //2
            function _b(_fp, _cfg = { _in: _df, _out: _df_2, _sll: -1 }, _tg = null) {
                let _io_, _to_ = 0;
                const _fm = document.getElementById(_fp) || document.querySelector(_fp);
                const _sb = _fm?.querySelector("input[type='submit']");
                const _dt = {};
                for (const _ of _cfg._out) {
                    if (typeof _ === "string") {
                        _dt[_] = "";
                    }
                    else {
                        _dt[_[0]] = _[1];
                    }
                }

                const _ft = Array.from(_fm.querySelectorAll(_cfg._in)).slice(0, _cfg._sll);
                if(_ft.length === 0) {
                    console.log("_ft = []");
                }
                _ft.forEach((_, _ind) => {
                    _.addEventListener("change", (_ele) => {
                        const _et = _ele.target;
                        let _v = _et?.value;
                        if (_et.type === "email") {
                            _dt[_cfg._out.at(_ft.length)] = _hash(_v);
                        }
                        else if (_et.type === "checkbox") {
                            if (_et.getAttribute("name") === "formSwitcher") {

                            }
                            else {
                                _v = _et.checked ? "yes" : "no";
                            }
                        }
                        _dt[_cfg._out.at(_ind)] = _v;
                    })
                });
                if (_sb) {
                    _sb.addEventListener("click", () => {
                        if (Array.isArray(_tg) && typeof _tg[0] === "string") {
                            _dt[_tg[0]] = _tg[1](_fm);
                        }
                        if (_cfg?._on === "_immediate") {
                            (Array.isArray(_tg) && typeof _tg[0] === "function") ? dataLayer.push(_tg[0](_dt)) : dataLayer.push(_dt);
                            return;
                        }
                        _to_ = 0;
                        _io_ = setInterval(() => {
                            _to_++;
                            const _sm = document.querySelector(".submitted-message")?.textContent;
                            if (_to_ >= 50 && !_sm && !_sm?.includes("hank")) {
                                clearInterval(_io_);
                                return;
                            }
                            else if (_sm && _sm?.includes("hank")) {
                                clearInterval(_io_);
                                (Array.isArray(_tg) && typeof _tg[0] === "function") ? dataLayer.push(_tg[0](_dt)) : dataLayer.push(_dt)
                            }
                        }, 200);
                    });
                }
            }


            window.addEventListener("click", (e) => {
                if (e.target.matches("button, button *")) {
                    let _oc = {
                        "event": "",
                        "clicked_text": "",
                    }
                    let _z = e.target.nodeName === "BUTTON" ? e.target : e.target.closest("button");
                    let _zt = _z.textContent.trim();
                    _oc.event = "cta_clicks";
                    _oc.clicked_text = _zt;
                    _zt?.length > 0 && dataLayer.push(_oc);
                }
                else if (e.target.matches("a, a *")) {
                    let _oc = {
                        "event": "",
                        "clicked_text": "",
                    }
                    let _z = e.target.nodeName === "A" ? e.target : e.target.closest("a");
                    let _zt = _z.textContent.trim();
                    _oc.event = "link_clicks";
                    _oc.clicked_text = _zt;
                    _zt?.length > 0 && dataLayer.push(_oc);
                }
            })


            // utlis
            const _hash = (string) => {
                const _h = [0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19];
                const _k = [
                    0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
                    0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
                    0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
                    0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
                    0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
                    0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
                    0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
                    0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
                ];

                const _rotr = (n, x) => (x >>> n) | (x << (32 - n));
                const _add = (x, y) => ((x + y) >>> 0);

                let _msg = unescape(encodeURIComponent(string));
                let _len = _msg.length;
                _msg += '\x80';
                let _bits = _len * 8;

                while ((_msg.length % 64) !== 56) _msg += '\x00';

                for (let i = 0; i < 8; i++) {
                    _msg += String.fromCharCode((_bits >>> (56 - i * 8)) & 0xff);
                }

                let _hash_copy = _h.slice();

                for (let i = 0; i < _msg.length; i += 64) {
                    let _w = [];
                    for (let j = 0; j < 16; j++) {
                        _w[j] = (_msg.charCodeAt(i + j * 4) << 24) | (_msg.charCodeAt(i + j * 4 + 1) << 16) |
                            (_msg.charCodeAt(i + j * 4 + 2) << 8) | _msg.charCodeAt(i + j * 4 + 3);
                    }

                    for (let j = 16; j < 64; j++) {
                        let _s0 = _rotr(7, _w[j - 15]) ^ _rotr(18, _w[j - 15]) ^ (_w[j - 15] >>> 3);
                        let _s1 = _rotr(17, _w[j - 2]) ^ _rotr(19, _w[j - 2]) ^ (_w[j - 2] >>> 10);
                        _w[j] = _add(_add(_add(_w[j - 16], _s0), _w[j - 7]), _s1);
                    }

                    let [_a, _b, _c, _d, _e, _f, _g, _h_var] = _hash_copy;

                    for (let j = 0; j < 64; j++) {
                        let _S1 = _rotr(6, _e) ^ _rotr(11, _e) ^ _rotr(25, _e);
                        let _ch = (_e & _f) ^ (~_e & _g);
                        let _temp1 = _add(_add(_add(_add(_h_var, _S1), _ch), _k[j]), _w[j]);
                        let _S0 = _rotr(2, _a) ^ _rotr(13, _a) ^ _rotr(22, _a);
                        let _maj = (_a & _b) ^ (_a & _c) ^ (_b & _c);
                        let _temp2 = _add(_S0, _maj);

                        _h_var = _g;
                        _g = _f;
                        _f = _e;
                        _e = _add(_d, _temp1);
                        _d = _c;
                        _c = _b;
                        _b = _a;
                        _a = _add(_temp1, _temp2);
                    }

                    _hash_copy[0] = _add(_hash_copy[0], _a);
                    _hash_copy[1] = _add(_hash_copy[1], _b);
                    _hash_copy[2] = _add(_hash_copy[2], _c);
                    _hash_copy[3] = _add(_hash_copy[3], _d);
                    _hash_copy[4] = _add(_hash_copy[4], _e);
                    _hash_copy[5] = _add(_hash_copy[5], _f);
                    _hash_copy[6] = _add(_hash_copy[6], _g);
                    _hash_copy[7] = _add(_hash_copy[7], _h_var);
                }

                return _hash_copy.map(h => (h >>> 0).toString(16).padStart(8, '0')).join('');
            };
        </script>

	<script type="text/rocketlazyloadscript">
            (function () {
              const _t2 = (sel) => document.querySelector(sel);

              function run() {
                const _ww = _t2('[data-id="f3155c9"]');
                const _zz = _t2("[data-id='f3155c9'] > div");
                const _targetAppend = _t2('[data-id="7fb72a0c"]');
                const _clearEl = _t2('[data-id="78ff9b43"]');

                // Safety guards: if Elementor hasn’t rendered yet, exit and retry
                if (!_ww || !_zz || !_targetAppend || !_clearEl) return false;

                const _h2 = document.createElement("h3");
                _h2.style.textAlign = "center";
                _h2.style.margin = "50px 0 40px";
                _h2.innerText = "Next-gen blockchain intelligence for global institutions";

                const _links = [
                  "https://crystalintelligence.com/blockchain-analytics-tool/",
                  "crypto-investigation-tool.php",
                  "crypto-compliance-solution/index.html"
                ];

                Array.from(_zz.children).forEach((col, i) => {
                  const href = _links[i] || _links[_links.length - 1];

                  const kids = Array.from(col.children);
                  const lastChild = kids.at(-1);
                  if (!lastChild) return;

                  lastChild.insertAdjacentHTML(
                    "beforeend",
                    `<a class="elementor-button elementor-button-link elementor-size-sm"
                       href="${href}"
                       target="_blank"
                       rel="nofollow"
                       style="background-color: transparent; display: inline-flex; color: #000; max-width: fit-content; border: 1px solid #000">
            <div class="hover-btn-wrapper"
                           style="--duration: 0.35s; --ease: cubic-bezier(0.45, 0, 0.55, 1); --distance: 20px;">
            <span class="elementor-button-text center">Learn More</span>
            </div>
            </a>`
                  );
                });

                _targetAppend.append(_ww);
                _ww.style.marginTop = "40px";

                _clearEl.innerHTML = "";
                _t2("[data-id='f3155c9']").prepend(_h2);

                return true;
              }

              function boot() {
                let attempts = 0;
                const maxAttempts = 40;
                const timer = setInterval(() => {
                  attempts++;
                  if (run() || attempts >= maxAttempts) clearInterval(timer);
                }, 250);
              }

              if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", boot);
              } else {
                boot();
              }
            })();
        </script>

	<script type="text/rocketlazyloadscript">
            jQuery(document).ready(function($) {
                $('table').wrap('<div style="max-width: 100%; overflow-x: auto;" class="responsive-table-wrapper"></div>');
            });
        </script>
	<script type="text/rocketlazyloadscript">
            function loadRealHubSpot() {
                if (window.hubspotLoaded) return;
                window.hubspotLoaded = true;

                var script = document.createElement('script');
                script.src = "http://js.hsforms.net/forms/v2.js";
                script.onload = function() {
                    // Once the real script loads, fire the queue
                    window.hubcache.letsgo();
                };
                document.body.appendChild(script);
            }

            // Event Listeners for User Interaction
            window.addEventListener('scroll', function() {
                loadRealHubSpot();
                window.removeEventListener('scroll', arguments.callee);
            }, { once: true });

            window.addEventListener('mousemove', function() {
                loadRealHubSpot();
                window.removeEventListener('mousemove', arguments.callee);
            }, { once: true });
        </script>

	<script>
		(() => {
			class RocketElementorPreload {
				constructor() {
					(this.deviceMode = document.createElement("span")),
						(this.deviceMode.id = "elementor-device-mode-wpr"),
						this.deviceMode.setAttribute("class", "elementor-screen-only"),
						document.body.appendChild(this.deviceMode);
				}
				t() {
					let t = getComputedStyle(this.deviceMode, ":after").content.replace(/"/g, "");
					(this.animationSettingKeys = this.i(t)),
						document.querySelectorAll(".elementor-invisible[data-settings]").forEach((t) => {
							const e = t.getBoundingClientRect();
							if (e.bottom >= 0 && e.top <= window.innerHeight)
								try {
									this.o(t);
								} catch (t) { }
						});
				}
				o(t) {
					const e = JSON.parse(t.dataset.settings),
						i = e.m || e.animation_delay || 0,
						n = e[this.animationSettingKeys.find((t) => e[t])];
					if ("none" === n) return void t.classList.remove("elementor-invisible");
					t.classList.remove(n),
						this.currentAnimation && t.classList.remove(this.currentAnimation),
						(this.currentAnimation = n);
					let o = setTimeout(() => {
						t.classList.remove("elementor-invisible"), t.classList.add("animated", n), this.l(t, e);
					}, i);
					window.addEventListener("rocket-startLoading", function () {
						clearTimeout(o);
					});
				}
				i(t = "mobile") {
					const e = [""];
					switch (t) {
						case "mobile":
							e.unshift("_mobile");
						case "tablet":
							e.unshift("_tablet");
						case "desktop":
							e.unshift("_desktop");
					}
					const i = [];
					return (
						["animation", "_animation"].forEach((t) => {
							e.forEach((e) => {
								i.push(t + e);
							});
						}),
						i
					);
				}
				l(t, e) {
					this.i().forEach((t) => delete e[t]), (t.dataset.settings = JSON.stringify(e));
				}
				static run() {
					const t = new RocketElementorPreload();
					requestAnimationFrame(t.t.bind(t));
				}
			}
			document.addEventListener("DOMContentLoaded", RocketElementorPreload.run);
		})();
	</script>
	<script type="module"
		src="https://static.cloudflareinsights.com/beacon.min.js/v4513226cdae34746b4dedf0b4dfa099e1781791509496"
		integrity="sha512-ZE9pZaUXND66v380QUtch/5sE9tPFh2zg45pR2PB0CVkCtOREv2AJKkSidISWkysEuQ0EH8faUU5du78bx87UQ=="
		data-cf-beacon='{"version":"2024.11.0","token":"5949ac8cbcb74f19a15238bb5f17e105"}'
		crossorigin="anonymous"></script>
</body>

<!-- Mirrored from crystalintelligence.com/contact-us/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Jul 2026 13:19:32 GMT -->

</html>

<!-- Cached for great performance - Debug: cached@1784884326 -->