<!DOCTYPE html>
<html lang="en-US">

  <!-- Mirrored from crystalintelligence.com/crypto-investigation-tool/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Jul 2026 13:17:49 GMT -->
  <!-- Added by HTTrack -->
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

  <head>
    <meta charset="UTF-8">
    <script>
      if (navigator.userAgent.match(/MSIE|Internet Explorer/i) || navigator.userAgent.match(/Trident\/7\..*?rv:11/i)) {
        var href = document.location.href;
        if (!href.match(/[?&]nowprocket/)) {
          if (href.indexOf("?") == -1) {
            if (href.indexOf("#") == -1) {
              document.location.href = href + "?nowprocket=1"
            } else {
              document.location.href = href.replace("#", "?nowprocket=1#")
            }
          } else {
            if (href.indexOf("#") == -1) {
              document.location.href = href + "&nowprocket=1"
            } else {
              document.location.href = href.replace("#", "&nowprocket=1#")
            }
          }
        }
      }
    </script>
    <script>
      (() => {
        class RocketLazyLoadScripts {
          constructor() {
            this.v = "2.0.5", this.userEvents = ["keydown", "keyup", "mousedown", "mouseup", "mousemove", "mouseover", "mouseout", "touchmove", "touchstart", "touchend", "touchcancel", "wheel", "click", "dblclick", "input"], this.attributeEvents = ["onblur", "onclick", "oncontextmenu", "ondblclick", "onfocus", "onmousedown", "onmouseenter", "onmouseleave", "onmousemove", "onmouseout", "onmouseover", "onmouseup", "onmousewheel", "onscroll", "onsubmit"]
          }
          async t() {
            this.i(), this.o(), /iP(ad|hone)/.test(navigator.userAgent) && this.h(), this.u(), this.l(this), this.m(), this.k(this), this.p(this), this._(), await Promise.all([this.R(), this.L()]), this.lastBreath = Date.now(), this.S(this), this.P(), this.D(), this.O(), this.M(), await this.C(this.delayedScripts.normal), await this.C(this.delayedScripts.defer), await this.C(this.delayedScripts.async), await this.T(), await this.F(), await this.j(), await this.A(), window.dispatchEvent(new Event("rocket-allScriptsLoaded")), this.everythingLoaded = !0, this.lastTouchEnd && await new Promise(t => setTimeout(t, 500 - Date.now() + this.lastTouchEnd)), this.I(), this.H(), this.U(), this.W()
          }
          i() {
            this.CSPIssue = sessionStorage.getItem("rocketCSPIssue"), document.addEventListener("securitypolicyviolation", t => {
              this.CSPIssue || "script-src-elem" !== t.violatedDirective || "data" !== t.blockedURI || (this.CSPIssue = !0, sessionStorage.setItem("rocketCSPIssue", !0))
            }, {
              isRocket: !0
            })
          }
          o() {
            window.addEventListener("pageshow", t => {
              this.persisted = t.persisted, this.realWindowLoadedFired = !0
            }, {
              isRocket: !0
            }), window.addEventListener("pagehide", () => {
              this.onFirstUserAction = null
            }, {
              isRocket: !0
            })
          }
          h() {
            let t;

            function e(e) {
              t = e
            }
            window.addEventListener("touchstart", e, {
              isRocket: !0
            }), window.addEventListener("touchend", function i(o) {
              o.changedTouches[0] && t.changedTouches[0] && Math.abs(o.changedTouches[0].pageX - t.changedTouches[0].pageX) < 10 && Math.abs(o.changedTouches[0].pageY - t.changedTouches[0].pageY) < 10 && o.timeStamp - t.timeStamp < 200 && (window.removeEventListener("touchstart", e, {
                isRocket: !0
              }), window.removeEventListener("touchend", i, {
                isRocket: !0
              }), "INPUT" === o.target.tagName && "text" === o.target.type || (o.target.dispatchEvent(new TouchEvent("touchend", {
                target: o.target,
                bubbles: !0
              })), o.target.dispatchEvent(new MouseEvent("mouseover", {
                target: o.target,
                bubbles: !0
              })), o.target.dispatchEvent(new PointerEvent("click", {
                target: o.target,
                bubbles: !0,
                cancelable: !0,
                detail: 1,
                clientX: o.changedTouches[0].clientX,
                clientY: o.changedTouches[0].clientY
              })), event.preventDefault()))
            }, {
              isRocket: !0
            })
          }
          q(t) {
            this.userActionTriggered || ("mousemove" !== t.type || this.firstMousemoveIgnored ? "keyup" === t.type || "mouseover" === t.type || "mouseout" === t.type || (this.userActionTriggered = !0, this.onFirstUserAction && this.onFirstUserAction()) : this.firstMousemoveIgnored = !0), "click" === t.type && t.preventDefault(), t.stopPropagation(), t.stopImmediatePropagation(), "touchstart" === this.lastEvent && "touchend" === t.type && (this.lastTouchEnd = Date.now()), "click" === t.type && (this.lastTouchEnd = 0), this.lastEvent = t.type, t.composedPath && t.composedPath()[0].getRootNode() instanceof ShadowRoot && (t.rocketTarget = t.composedPath()[0]), this.savedUserEvents.push(t)
          }
          u() {
            this.savedUserEvents = [], this.userEventHandler = this.q.bind(this), this.userEvents.forEach(t => window.addEventListener(t, this.userEventHandler, {
              passive: !1,
              isRocket: !0
            })), document.addEventListener("visibilitychange", this.userEventHandler, {
              isRocket: !0
            })
          }
          U() {
            this.userEvents.forEach(t => window.removeEventListener(t, this.userEventHandler, {
              passive: !1,
              isRocket: !0
            })), document.removeEventListener("visibilitychange", this.userEventHandler, {
              isRocket: !0
            }), this.savedUserEvents.forEach(t => {
              (t.rocketTarget || t.target).dispatchEvent(new window[t.constructor.name](t.type, t))
            })
          }
          m() {
            const t = "return false",
              e = Array.from(this.attributeEvents, t => "data-rocket-" + t),
              i = "[" + this.attributeEvents.join("],[") + "]",
              o = "[data-rocket-" + this.attributeEvents.join("],[data-rocket-") + "]",
              s = (e, i, o) => {
                o && o !== t && (e.setAttribute("data-rocket-" + i, o), e["rocket" + i] = new Function("event", o), e.setAttribute(i, t))
              };
            new MutationObserver(t => {
              for (const n of t) "attributes" === n.type && (n.attributeName.startsWith("data-rocket-") || this.everythingLoaded ? n.attributeName.startsWith("data-rocket-") && this.everythingLoaded && this.N(n.target, n.attributeName.substring(12)) : s(n.target, n.attributeName, n.target.getAttribute(n.attributeName))), "childList" === n.type && n.addedNodes.forEach(t => {
                if (t.nodeType === Node.ELEMENT_NODE)
                  if (this.everythingLoaded)
                    for (const i of [t, ...t.querySelectorAll(o)])
                      for (const t of i.getAttributeNames()) e.includes(t) && this.N(i, t.substring(12));
                  else
                    for (const e of [t, ...t.querySelectorAll(i)])
                      for (const t of e.getAttributeNames()) this.attributeEvents.includes(t) && s(e, t, e.getAttribute(t))
              })
            }).observe(document, {
              subtree: !0,
              childList: !0,
              attributeFilter: [...this.attributeEvents, ...e]
            })
          }
          I() {
            this.attributeEvents.forEach(t => {
              document.querySelectorAll("[data-rocket-" + t + "]").forEach(e => {
                this.N(e, t)
              })
            })
          }
          N(t, e) {
            const i = t.getAttribute("data-rocket-" + e);
            i && (t.setAttribute(e, i), t.removeAttribute("data-rocket-" + e))
          }
          k(t) {
            Object.defineProperty(HTMLElement.prototype, "onclick", {
              get() {
                return this.rocketonclick || null
              },
              set(e) {
                this.rocketonclick = e, this.setAttribute(t.everythingLoaded ? "onclick" : "data-rocket-onclick", "this.rocketonclick(event)")
              }
            })
          }
          S(t) {
            function e(e, i) {
              let o = e[i];
              e[i] = null, Object.defineProperty(e, i, {
                get: () => o,
                set(s) {
                  t.everythingLoaded ? o = s : e["rocket" + i] = o = s
                }
              })
            }
            e(document, "onreadystatechange"), e(window, "onload"), e(window, "onpageshow");
            try {
              Object.defineProperty(document, "readyState", {
                get: () => t.rocketReadyState,
                set(e) {
                  t.rocketReadyState = e
                },
                configurable: !0
              }), document.readyState = "loading"
            } catch (t) {
              console.log("WPRocket DJE readyState conflict, bypassing")
            }
          }
          l(t) {
            this.originalAddEventListener = EventTarget.prototype.addEventListener, this.originalRemoveEventListener = EventTarget.prototype.removeEventListener, this.savedEventListeners = [], EventTarget.prototype.addEventListener = function(e, i, o) {
              o && o.isRocket || !t.B(e, this) && !t.userEvents.includes(e) || t.B(e, this) && !t.userActionTriggered || e.startsWith("rocket-") || t.everythingLoaded ? t.originalAddEventListener.call(this, e, i, o) : (t.savedEventListeners.push({
                target: this,
                remove: !1,
                type: e,
                func: i,
                options: o
              }), "mouseenter" !== e && "mouseleave" !== e || t.originalAddEventListener.call(this, e, t.savedUserEvents.push, o))
            }, EventTarget.prototype.removeEventListener = function(e, i, o) {
              o && o.isRocket || !t.B(e, this) && !t.userEvents.includes(e) || t.B(e, this) && !t.userActionTriggered || e.startsWith("rocket-") || t.everythingLoaded ? t.originalRemoveEventListener.call(this, e, i, o) : t.savedEventListeners.push({
                target: this,
                remove: !0,
                type: e,
                func: i,
                options: o
              })
            }
          }
          J(t, e) {
            this.savedEventListeners = this.savedEventListeners.filter(i => {
              let o = i.type,
                s = i.target || window;
              return e !== o || t !== s || (this.B(o, s) && (i.type = "rocket-" + o), this.$(i), !1)
            })
          }
          H() {
            EventTarget.prototype.addEventListener = this.originalAddEventListener, EventTarget.prototype.removeEventListener = this.originalRemoveEventListener, this.savedEventListeners.forEach(t => this.$(t))
          }
          $(t) {
            t.remove ? this.originalRemoveEventListener.call(t.target, t.type, t.func, t.options) : this.originalAddEventListener.call(t.target, t.type, t.func, t.options)
          }
          p(t) {
            let e;

            function i(e) {
              return t.everythingLoaded ? e : e.split(" ").map(t => "load" === t || t.startsWith("load.") ? "rocket-jquery-load" : t).join(" ")
            }

            function o(o) {
              function s(e) {
                const s = o.fn[e];
                o.fn[e] = o.fn.init.prototype[e] = function() {
                  return this[0] === window && t.userActionTriggered && ("string" == typeof arguments[0] || arguments[0] instanceof String ? arguments[0] = i(arguments[0]) : "object" == typeof arguments[0] && Object.keys(arguments[0]).forEach(t => {
                    const e = arguments[0][t];
                    delete arguments[0][t], arguments[0][i(t)] = e
                  })), s.apply(this, arguments), this
                }
              }
              if (o && o.fn && !t.allJQueries.includes(o)) {
                const e = {
                  DOMContentLoaded: [],
                  "rocket-DOMContentLoaded": []
                };
                for (const t in e) document.addEventListener(t, () => {
                  e[t].forEach(t => t())
                }, {
                  isRocket: !0
                });
                o.fn.ready = o.fn.init.prototype.ready = function(i) {
                  function s() {
                    parseInt(o.fn.jquery) > 2 ? setTimeout(() => i.bind(document)(o)) : i.bind(document)(o)
                  }
                  return "function" == typeof i && (t.realDomReadyFired ? !t.userActionTriggered || t.fauxDomReadyFired ? s() : e["rocket-DOMContentLoaded"].push(s) : e.DOMContentLoaded.push(s)), this
                }, s("on"), s("one"), s("off"), t.allJQueries.push(o)
              }
              e = o
            }
            t.allJQueries = [], o(window.jQuery), Object.defineProperty(window, "jQuery", {
              get: () => e,
              set(t) {
                o(t)
              }
            })
          }
          P() {
            const t = new Map;
            document.write = document.writeln = function(e) {
              const i = document.currentScript,
                o = document.createRange(),
                s = i.parentElement;
              let n = t.get(i);
              void 0 === n && (n = i.nextSibling, t.set(i, n));
              const c = document.createDocumentFragment();
              o.setStart(c, 0), c.appendChild(o.createContextualFragment(e)), s.insertBefore(c, n)
            }
          }
          async R() {
            return new Promise(t => {
              this.userActionTriggered ? t() : this.onFirstUserAction = t
            })
          }
          async L() {
            return new Promise(t => {
              document.addEventListener("DOMContentLoaded", () => {
                this.realDomReadyFired = !0, t()
              }, {
                isRocket: !0
              })
            })
          }
          async j() {
            return this.realWindowLoadedFired ? Promise.resolve() : new Promise(t => {
              window.addEventListener("load", t, {
                isRocket: !0
              })
            })
          }
          M() {
            this.pendingScripts = [];
            this.scriptsMutationObserver = new MutationObserver(t => {
              for (const e of t) e.addedNodes.forEach(t => {
                "SCRIPT" !== t.tagName || !t.src || t.noModule || t.isWPRocket || this.pendingScripts.push({
                  script: t,
                  promise: new Promise(e => {
                    const i = () => {
                      const i = this.pendingScripts.findIndex(e => e.script === t);
                      i >= 0 && this.pendingScripts.splice(i, 1), e()
                    };
                    t.addEventListener("load", i, {
                      isRocket: !0
                    }), t.addEventListener("error", i, {
                      isRocket: !0
                    }), setTimeout(i, 1e3)
                  })
                })
              })
            }), this.scriptsMutationObserver.observe(document, {
              childList: !0,
              subtree: !0
            })
          }
          async F() {
            await this.X(), this.pendingScripts.length ? (await this.pendingScripts[0].promise, await this.F()) : this.scriptsMutationObserver.disconnect()
          }
          D() {
            this.delayedScripts = {
              normal: [],
              async: [],
              defer: []
            }, document.querySelectorAll("script[type$=rocketlazyloadscript]").forEach(t => {
              t.hasAttribute("data-rocket-src") ? t.hasAttribute("async") && !1 !== t.async ? this.delayedScripts.async.push(t) : t.hasAttribute("defer") && !1 !== t.defer || "module" === t.getAttribute("data-rocket-type") ? this.delayedScripts.defer.push(t) : this.delayedScripts.normal.push(t) : this.delayedScripts.normal.push(t)
            })
          }
          async _() {
            await this.L();
            let t = [];
            document.querySelectorAll("script[type$=rocketlazyloadscript][data-rocket-src]").forEach(e => {
              let i = e.getAttribute("data-rocket-src");
              if (i && !i.startsWith("data:")) {
                i.startsWith("//") && (i = location.protocol + i);
                try {
                  const o = new URL(.. / investigations / ideology - conflict - crypto - in - post - assad - syria / index.html).origin;
                  o !== location.origin && t.push({
                    src: o,
                    crossOrigin: e.crossOrigin || "module" === e.getAttribute("data-rocket-type")
                  })
                } catch (t) {}
              }
            }), t = [...new Map(t.map(t => [JSON.stringify(t), t])).values()], this.Y(t, "preconnect")
          }
          async G(t) {
            if (await this.K(), !0 !== t.noModule || !("noModule" in HTMLScriptElement.prototype)) return new Promise(e => {
              let i;

              function o() {
                (i || t).setAttribute("data-rocket-status", "executed"), e()
              }
              try {
                if (navigator.userAgent.includes("Firefox/index.html") || "" === navigator.vendor || this.CSPIssue) i = document.createElement("script"), [...t.attributes].forEach(t => {
                  let e = t.nodeName;
                  "type" !== e && ("data-rocket-type" === e && (e = "type"), "data-rocket-src" === e && (e = "src"), i.setAttribute(e, t.nodeValue))
                }), t.text && (i.text = t.text), t.nonce && (i.nonce = t.nonce), i.hasAttribute("src") ? (i.addEventListener("load", o, {
                  isRocket: !0
                }), i.addEventListener("error", () => {
                  i.setAttribute("data-rocket-status", "failed-network"), e()
                }, {
                  isRocket: !0
                }), setTimeout(() => {
                  i.isConnected || e()
                }, 1)) : (i.text = t.text, o()), i.isWPRocket = !0, t.parentNode.replaceChild(i, t);
                else {
                  const i = t.getAttribute("data-rocket-type"),
                    s = t.getAttribute("data-rocket-src");
                  i ? (t.type = i, t.removeAttribute("data-rocket-type")) : t.removeAttribute("type"), t.addEventListener("load", o, {
                    isRocket: !0
                  }), t.addEventListener("error", i => {
                    this.CSPIssue && i.target.src.startsWith("data:") ? (console.log("WPRocket: CSP fallback activated"), t.removeAttribute("src"), this.G(t).then(e)) : (t.setAttribute("data-rocket-status", "failed-network"), e())
                  }, {
                    isRocket: !0
                  }), s ? (t.fetchPriority = "high", t.removeAttribute("data-rocket-src"), t.src = s) : t.src = "data:text/javascript;base64," + window.btoa(unescape(encodeURIComponent(t.text)))
                }
              } catch (i) {
                t.setAttribute("data-rocket-status", "failed-transform"), e()
              }
            });
            t.setAttribute("data-rocket-status", "skipped")
          }
          async C(t) {
            const e = t.shift();
            return e ? (e.isConnected && await this.G(e), this.C(t)) : Promise.resolve()
          }
          O() {
            this.Y([...this.delayedScripts.normal, ...this.delayedScripts.defer, ...this.delayedScripts.async], "preload")
          }
          Y(t, e) {
            this.trash = this.trash || [];
            let i = !0;
            var o = document.createDocumentFragment();
            t.forEach(t => {
              const s = t.getAttribute && t.getAttribute("data-rocket-src") || t.src;
              if (s && !s.startsWith("data:")) {
                const n = document.createElement("link");
                n.href = s, n.rel = e, "preconnect" !== e && (n.as = "script", n.fetchPriority = i ? "high" : "low"), t.getAttribute && "module" === t.getAttribute("data-rocket-type") && (n.crossOrigin = !0), t.crossOrigin && (n.crossOrigin = t.crossOrigin), t.integrity && (n.integrity = t.integrity), t.nonce && (n.nonce = t.nonce), o.appendChild(n), this.trash.push(n), i = !1
              }
            }), document.head.appendChild(o)
          }
          W() {
            this.trash.forEach(t => t.remove())
          }
          async T() {
            try {
              document.readyState = "interactive"
            } catch (t) {}
            this.fauxDomReadyFired = !0;
            try {
              await this.K(), this.J(document, "readystatechange"), document.dispatchEvent(new Event("rocket-readystatechange")), await this.K(), document.rocketonreadystatechange && document.rocketonreadystatechange(), await this.K(), this.J(document, "DOMContentLoaded"), document.dispatchEvent(new Event("rocket-DOMContentLoaded")), await this.K(), this.J(window, "DOMContentLoaded"), window.dispatchEvent(new Event("rocket-DOMContentLoaded"))
            } catch (t) {
              console.error(t)
            }
          }
          async A() {
            try {
              document.readyState = "complete"
            } catch (t) {}
            try {
              await this.K(), this.J(document, "readystatechange"), document.dispatchEvent(new Event("rocket-readystatechange")), await this.K(), document.rocketonreadystatechange && document.rocketonreadystatechange(), await this.K(), this.J(window, "load"), window.dispatchEvent(new Event("rocket-load")), await this.K(), window.rocketonload && window.rocketonload(), await this.K(), this.allJQueries.forEach(t => t(window).trigger("rocket-jquery-load")), await this.K(), this.J(window, "pageshow");
              const t = new Event("rocket-pageshow");
              t.persisted = this.persisted, window.dispatchEvent(t), await this.K(), window.rocketonpageshow && window.rocketonpageshow({
                persisted: this.persisted
              })
            } catch (t) {
              console.error(t)
            }
          }
          async K() {
            Date.now() - this.lastBreath > 45 && (await this.X(), this.lastBreath = Date.now())
          }
          async X() {
            return document.hidden ? new Promise(t => setTimeout(t)) : new Promise(t => requestAnimationFrame(t))
          }
          B(t, e = window) {
            return e === document && "readystatechange" === t || (e === document && "DOMContentLoaded" === t || (e === window && "DOMContentLoaded" === t || (e === window && "load" === t || e === window && "pageshow" === t)))
          }
          static run() {
            (new RocketLazyLoadScripts).t()
          }
        }
        RocketLazyLoadScripts.run()
      })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />

    <!-- This site is optimized with the Yoast SEO Premium plugin v24.6 (Yoast SEO v28.0) - https://yoast.com/product/yoast-seo-premium-wordpress/ -->
    <title>Crypto investigation tool for Law, Government and Investigators</title>

    <link rel="preload" data-rocket-preload as="image" href="../rohirov/2026/07/Blog-mono-1.png" imagesrcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-768x388.png 768w" imagesizes="(max-width: 1244px) 100vw, 1244px" fetchpriority="high">
    <meta name="description" content="Discover our blockchain forensics and crypto investigation tool, specifically designed to assist with crypto crime and fraud investigations." />
    <link rel="canonical" href="index.html" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Investigations" />
    <meta property="og:description" content="Discover our blockchain forensics and crypto investigation tool, specifically designed to assist with crypto crime and fraud investigations." />
    <meta property="og:url" content="https://crystalintelligence.com/crypto-investigation-tool/" />
    <meta property="og:site_name" content="Crystal Intelligence" />
    <meta property="article:publisher" content="https://www.facebook.com/CrystalBlockchainAnalytics" />
    <meta property="article:modified_time" content="2026-07-07T17:40:42+00:00" />
    <meta property="og:image" content="https://crystalintelligence.com/rohirov/2026/01/Screenshot-2026-01-22-at-16.44.24.png" />
    <meta property="og:image:width" content="2092" />
    <meta property="og:image:height" content="1226" />
    <meta property="og:image:type" content="image/png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@CrystalPlatform" />
    <meta name="twitter:label1" content="Est. reading time" />
    <meta name="twitter:data1" content="14 minutes" />
    <script type="application/ld+json" class="yoast-schema-graph">
      {
        "@context": "https:\/\/schema.org",
        "@graph": [{
          "@type": "WebPage",
          "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/",
          "url": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/",
          "name": "Crypto investigation tool for Law, Government and Investigators",
          "isPartOf": {
            "@id": "https:\/\/crystalintelligence.com\/#website"
          },
          "primaryImageOfPage": {
            "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/#primaryimage"
          },
          "image": {
            "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/#primaryimage"
          },
          "thumbnailUrl": "https:\/\/crystalintelligence.com\/rohirov\/2026\/03\/19-1.jpg",
          "datePublished": "2023-12-13T07:51:18+00:00",
          "dateModified": "2026-07-07T17:40:42+00:00",
          "description": "Discover our blockchain forensics and crypto investigation tool, specifically designed to assist with crypto crime and fraud investigations.",
          "breadcrumb": {
            "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/#breadcrumb"
          },
          "inLanguage": "en-US",
          "potentialAction": [{
            "@type": "ReadAction",
            "target": ["https:\/\/crystalintelligence.com\/crypto-investigation-tool\/"]
          }]
        }, {
          "@type": "ImageObject",
          "inLanguage": "en-US",
          "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/#primaryimage",
          "url": "https:\/\/crystalintelligence.com\/rohirov\/2026\/03\/19-1.jpg",
          "contentUrl": "https:\/\/crystalintelligence.com\/rohirov\/2026\/03\/19-1.jpg",
          "width": 1920,
          "height": 1080
        }, {
          "@type": "BreadcrumbList",
          "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/#breadcrumb",
          "itemListElement": [{
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https:\/\/crystalintelligence.com\/"
          }, {
            "@type": "ListItem",
            "position": 2,
            "name": "Investigations"
          }]
        }, {
          "@type": "WebSite",
          "@id": "https:\/\/crystalintelligence.com\/#website",
          "url": "https:\/\/crystalintelligence.com\/",
          "name": "Crystal Intelligence",
          "description": "Crystal Intelligence provides transaction monitoring and analysis for financial institutions",
          "publisher": {
            "@id": "https:\/\/crystalintelligence.com\/#organization"
          },
          "potentialAction": [{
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
          }],
          "inLanguage": "en-US"
        }, {
          "@type": "Organization",
          "@id": "https:\/\/crystalintelligence.com\/#organization",
          "name": "Crystal Intelligence",
          "alternateName": "Crystal Intelligence",
          "url": "https:\/\/crystalintelligence.com\/",
          "logo": {
            "@type": "ImageObject",
            "inLanguage": "en-US",
            "@id": "https:\/\/crystalintelligence.com\/#\/schema\/logo\/image\/",
            "url": "https:\/\/crystalintelligence.com\/rohirov\/2025\/09\/crystal-intelligence-logo.svg",
            "contentUrl": "https:\/\/crystalintelligence.com\/rohirov\/2025\/09\/crystal-intelligence-logo.svg",
            "width": 152,
            "height": 42,
            "caption": "Crystal Intelligence"
          },
          "image": {
            "@id": "https:\/\/crystalintelligence.com\/#\/schema\/logo\/image\/"
          },
          "sameAs": ["https:\/\/www.facebook.com\/CrystalBlockchainAnalytics", "index.html\/\/x.com\/CrystalPlatform", "https:\/\/www.linkedin.com\/company\/crystal-blockchain-analytics\/"]
        }]
      }
    </script>
    <!-- / Yoast SEO Premium plugin. -->

    <link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed" href="../dacomuf/oembed/1.0/embede958.json?url=https%3A%2F%2Fcrystalintelligence.com%2Fcrypto-investigation-tool%2F" />
    <link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed" href="../dacomuf/oembed/1.0/embedabbf?url=https%3A%2F%2Fcrystalintelligence.com%2Fcrypto-investigation-tool%2F&amp;format=xml" />
    <link rel='stylesheet' href='../licuvar/cache/wph/7e51032e.css' media='all' />
    <link rel='stylesheet' href='../licuvar/cache/wph/d8066139.css' media='all' />
    <link rel='stylesheet' href='../licuvar/cache/wph/1ae7a303.css' media='all' />
    <link rel='stylesheet' href='../licuvar/cache/wph/dc3f11eb.css' media='all' />
    <link rel="stylesheet" id="crystal-styles-css" href="../licuvar/cache/wph/f0cc7a56.css" media="all">
    <link rel="stylesheet" id="crystal-icons-css" href="../licuvar/cache/wph/9975147a.css" media="all">
    <link rel='stylesheet' id='swiper-css-css' href='https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css' media='all' />
    <link rel="stylesheet" id="elementor-frontend-css" href="../licuvar/cache/wph/536131cb.css" media="all">
    <link rel="stylesheet" id="widget-image-css" href="../licuvar/cache/wph/af7f2a5a.css" media="all">
    <link rel="stylesheet" id="widget-heading-css" href="../licuvar/cache/wph/fb90e47e.css" media="all">
    <link rel="stylesheet" id="e-motion-fx-css" href="../licuvar/cache/wph/90488a0f.css" media="all">
    <link rel="stylesheet" id="widget-icon-box-css" href="../licuvar/cache/wph/22d59ffe.css" media="all">
    <link rel="stylesheet" id="widget-image-box-css" href="../licuvar/cache/wph/5586e2d1.css" media="all">
    <link rel="stylesheet" id="e-animation-fadeIn-css" href="../licuvar/cache/wph/bfc3c11f.css" media="all">
    <link rel="stylesheet" id="widget-mega-menu-css" href="../licuvar/cache/wph/731e6b8f.css" media="all">
    <link rel="stylesheet" id="widget-nav-menu-css" href="../licuvar/cache/wph/9f76215a.css" media="all">
    <link rel="stylesheet" id="e-sticky-css" href="../licuvar/cache/wph/10291ab3.css" media="all">
    <link rel="stylesheet" id="e-animation-slideInRight-css" href="../licuvar/cache/wph/9035d69b.css" media="all">
    <link rel="stylesheet" id="widget-off-canvas-css" href="../licuvar/cache/wph/95968c46.css" media="all">
    <link rel="stylesheet" id="widget-icon-list-css" href="../licuvar/cache/wph/9b080c5a.css" media="all">
    <link rel="stylesheet" id="elementor-post-34244-css" href="../licuvar/cache/wph/dc1116ac.css" media="all">
    <link rel="stylesheet" id="widget-spacer-css" href="../licuvar/cache/wph/00cf557f.css" media="all">
    <link rel="stylesheet" id="widget-testimonial-css" href="../licuvar/cache/wph/62676625.css" media="all">
    <link rel="stylesheet" id="widget-nested-accordion-css" href="../licuvar/cache/wph/3c385fa5.css" media="all">
    <link rel="stylesheet" id="swiper-css" href="../licuvar/cache/wph/a2f20e48.css" media="all">
    <link rel="stylesheet" id="e-swiper-css" href="../licuvar/cache/wph/57fa4485.css" media="all">
    <link rel="stylesheet" id="widget-loop-common-css" href="../licuvar/cache/wph/7367830d.css" media="all">
    <link rel="stylesheet" id="widget-loop-carousel-css" href="../licuvar/cache/wph/08f63a31.css" media="all">
    <link rel="stylesheet" id="elementor-post-25320-css" href="../licuvar/cache/wph/f193a2d9.css" media="all">
    <link rel="stylesheet" id="elementor-post-34250-css" href="../licuvar/cache/wph/0a25585b.css" media="all">
    <link rel="stylesheet" id="elementor-post-34236-css" href="../licuvar/cache/wph/c3a80cc0.css" media="all">
    <link rel='stylesheet' href='../licuvar/cache/wph/abc69c62.css' media='all' />
    <script type="text/rocketlazyloadscript" id="jquery-core-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/jquery.min.js?ver=3.7.1"></script>
    <script type="text/rocketlazyloadscript" id="jquery-migrate-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/jquery-migrate.min.js?ver=3.4.1"></script>
    <script id="main-js-js-extra">
      var my_ajax_object = {
        "ajax_url": "https://crystalintelligence.com/magiqih",
        "load_more_posts_nonce": "c648e97626",
        "search_posts_nonce": "fb254ba86a"
      };
      //# sourceURL=main-js-js-extra
    </script>
    <script type="text/rocketlazyloadscript" data-minify="1" id="main-js-js" data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/wp-content/themes/Crystal/assets/js/main.js?ver=1784647508"></script>
    <link rel="https://api.w.org/" href="../dacomuf/index.html" />
    <link rel="alternate" title="JSON" type="application/json" href="../dacomuf/wp/v2/pages/25320.json" />
    <link rel='shortlink' href='../index612a.html?p=25320' />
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
        "mainEntityOfPage": {
          "@type": "WebPage",
          "@id": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/"
        },
        "url": "https:\/\/crystalintelligence.com\/crypto-investigation-tool\/",
        "headline": "Investigations",
        "datePublished": "2023-12-13T09:51:18+02:00",
        "dateModified": "2026-07-07T19:40:42+02:00",
        "publisher": {
          "@type": "Organization",
          "@id": "https:\/\/crystalintelligence.com\/#organization",
          "name": "Crystal Intelligence",
          "logo": {
            "@type": "ImageObject",
            "url": "",
            "width": 600,
            "height": 60
          }
        },
        "image": {
          "@type": "ImageObject",
          "url": "https:\/\/crystalintelligence.com\/rohirov\/2026\/03\/19-1.jpg",
          "width": 1920,
          "height": 1080
        },
        "description": "Investigate crypto crime with accurate blockchain data Blockchain forensics and crypto investigation platform for law enforcement, government agencies, and investigative teams. Get a demo Why is crypto hard to investigate? Crypto crime is growing As digital assets go mainstream, more criminal activity moves on-chain—from fraud and ransomware to sanctions",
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
    <link rel='stylesheet' href='../licuvar/cache/wph/056aa779.css' media='all' />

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
    <link rel='stylesheet' href='../licuvar/cache/wph/dc5c9045.css' media='all' />
    <link rel='stylesheet' href='../licuvar/cache/wph/68e9a75a.css' media='all' />
    <link rel="icon" href="../rohirov/2026/06/round.svg" sizes="32x32" />
    <link rel="icon" href="../rohirov/2026/06/round.svg" sizes="192x192" />
    <link rel="apple-touch-icon" href="../rohirov/2026/06/round.svg" />
    <meta name="msapplication-TileImage" content="https://crystalintelligence.com/rohirov/2026/06/round.svg" />
    <link rel='stylesheet' href='../licuvar/cache/wph/49c54c6a.css' media='all' />
  </head>

  <body class="wp-singular page-template-default page page-id-25320 wp-custom-logo wp-theme-Crystal elementor-default elementor-kit-34244 elementor-page elementor-page-25320">
    <!-- Google Tag Manager (noscript) -->
    <noscript data-cookieconsent="ignore"><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WMRT7Q9" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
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

    <noscript><img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=3502802&amp;fmt=gif" /></noscript>
	<?php include('import/header-content.php'); ?>
    <div data-elementor-type="wp-page" data-elementor-id="25320" class="elementor elementor-25320" data-elementor-post-type="page">
      <div class="elementor-element elementor-element-6e991b60 e-flex e-con-boxed e-con e-parent" data-id="6e991b60" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-7648c73b elementor-widget elementor-widget-spacer" data-id="7648c73b" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
            <div class="elementor-widget-container">
              <div class="elementor-spacer">
                <div class="elementor-spacer-inner"></div>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-10539ffc e-con-full e-flex e-con e-child" data-id="10539ffc" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-3ce071f elementor-widget-laptop__width-initial elementor-widget-tablet_extra__width-initial elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget-widescreen__width-initial elementor-widget elementor-widget-heading" data-id="3ce071f" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
              <div class="elementor-widget-container">
                <h1 class="elementor-heading-title elementor-size-default">Investigate crypto crime with accurate blockchain data</h1>
              </div>
            </div>
            <div class="elementor-element elementor-element-5c06ebac elementor-widget-laptop__width-initial elementor-widget-tablet_extra__width-initial elementor-widget-tablet__width-initial elementor-widget elementor-widget-text-editor" data-id="5c06ebac" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
              <div class="elementor-widget-container">
                <p style="text-align: center;">Blockchain forensics and crypto investigation platform for law enforcement, government agencies, and investigative teams.</p>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-3a7b7e2b e-con-full e-flex e-con e-child" data-id="3a7b7e2b" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-3c5b36d0 elementor-widget elementor-widget-button" data-id="3c5b36d0" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
              <div class="elementor-widget-container">
                <div class="elementor-button-wrapper">
                  <a class="elementor-button elementor-button-link elementor-size-sm" href="#get_crystal">
                    <span class="elementor-button-content-wrapper">
                      <span class="elementor-button-text">Get a demo</span>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-6edb75bb elementor-widget elementor-widget-spacer" data-id="6edb75bb" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
            <div class="elementor-widget-container">
              <div class="elementor-spacer">
                <div class="elementor-spacer-inner"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="elementor-element elementor-element-704790e3 e-flex e-con-boxed e-con e-parent" data-id="704790e3" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-3cdb8911 elementor-widget__width-initial elementor-widget-tablet_extra__width-initial elementor-widget elementor-widget-heading" data-id="3cdb8911" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
            <div class="elementor-widget-container">
              <h3 class="elementor-heading-title elementor-size-default">Why is crypto hard to investigate?</h3>
            </div>
          </div>
          <div class="elementor-element elementor-element-43cd1693 e-con-full e-flex e-con e-child" data-id="43cd1693" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-3a7e5db7 e-con-full e-flex e-con e-child" data-id="3a7e5db7" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-1ee7f9d e-con-full e-flex e-con e-child" data-id="1ee7f9d" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-58e7915e elementor-widget elementor-widget-image" data-id="58e7915e" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
                  <div class="elementor-widget-container">
                    <img decoding="async" width="44" height="44" data-src="https://crystalintelligence.com/rohirov/2025/12/Detect-illict-flows_Icon.svg" class="attachment-full size-full wp-image-34411 lazyload" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 44px; --smush-placeholder-aspect-ratio: 44/44;" />
                  </div>
                </div>
                <div class="elementor-element elementor-element-35f7e0db elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading" data-id="35f7e0db" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <h4 class="elementor-heading-title elementor-size-default">Crypto crime is
                      growing</h4>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-42a5854b e-con-full e-flex e-con e-child" data-id="42a5854b" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-106da9fd elementor-widget elementor-widget-heading" data-id="106da9fd" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <p class="elementor-heading-title elementor-size-default">As digital assets go mainstream, more criminal activity moves on-chain—from fraud and ransomware to sanctions evasion.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-100ea780 e-con-full e-flex e-con e-child" data-id="100ea780" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-65e81865 e-con-full e-flex e-con e-child" data-id="65e81865" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-53f027e8 elementor-widget elementor-widget-image" data-id="53f027e8" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
                  <div class="elementor-widget-container">
                    <img decoding="async" width="44" height="44" data-src="https://crystalintelligence.com/rohirov/2025/12/Send-information_Icon.svg" class="attachment-full size-full wp-image-34409 lazyload" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 44px; --smush-placeholder-aspect-ratio: 44/44;" />
                  </div>
                </div>
                <div class="elementor-element elementor-element-7bb83ff6 elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading" data-id="7bb83ff6" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <h4 class="elementor-heading-title elementor-size-default">More sophisticated criminal methods</h4>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-1fa32dcf e-con-full e-flex e-con e-child" data-id="1fa32dcf" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-60067847 elementor-widget elementor-widget-heading" data-id="60067847" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <p class="elementor-heading-title elementor-size-default">Chain-hopping, mixers, and cross-chain bridges make tracing funds harder. Investigators need tools that keep pace.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-499f5709 e-con-full e-flex e-con e-child" data-id="499f5709" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-33846136 e-con-full e-flex e-con e-child" data-id="33846136" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-7dcb41a8 elementor-widget elementor-widget-image" data-id="7dcb41a8" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
                  <div class="elementor-widget-container">
                    <img decoding="async" width="44" height="44" data-src="https://crystalintelligence.com/rohirov/2025/12/Lack-of-resources-and-skills.svg" class="attachment-full size-full wp-image-34410 lazyload" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 44px; --smush-placeholder-aspect-ratio: 44/44;" />
                  </div>
                </div>
                <div class="elementor-element elementor-element-6c81fb9c elementor-widget-mobile__width-initial elementor-widget elementor-widget-heading" data-id="6c81fb9c" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <h4 class="elementor-heading-title elementor-size-default">Lack of resources and

                      skills</h4>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-610cce13 e-con-full e-flex e-con e-child" data-id="610cce13" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-467da69b elementor-widget elementor-widget-heading" data-id="467da69b" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                  <div class="elementor-widget-container">
                    <p class="elementor-heading-title elementor-size-default">Investigations require modern tools, trusted data and skilled analysts to solve them rapidly

                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="elementor-element elementor-element-1ee7e9ea e-flex e-con-boxed e-con e-parent" data-id="1ee7e9ea" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-7c1612bb e-con-full e-flex e-con e-child" data-id="7c1612bb" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-3f1f0dfb elementor-widget elementor-widget-heading" data-id="3f1f0dfb" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
              <div class="elementor-widget-container">
                <h2 class="elementor-heading-title elementor-size-default">Solution built for investigators</h2>
              </div>
            </div>
            <div class="elementor-element elementor-element-4052e36a elementor-widget elementor-widget-heading" data-id="4052e36a" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
              <div class="elementor-widget-container">
                <p class="elementor-heading-title elementor-size-default">Trace funds, identify suspects, and build cases faster with Crystal's blockchain intelligence, trusted data, and intuitive visualisation tools.</p>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-6fa4c67b e-con-full e-flex e-con e-child" data-id="6fa4c67b" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-22b145ca elementor-widget elementor-widget-icon-box" data-id="22b145ca" data-element_type="widget" data-e-type="widget" data-widget_type="icon-box.default">
              <div class="elementor-widget-container">
                <div class="elementor-icon-box-wrapper">

                  <div class="elementor-icon-box-content">

                    <h4 class="elementor-icon-box-title">
                      <span>
                        Achieve real-time visibility </span>
                    </h4>

                    <p class="elementor-icon-box-description">
                      Follow funds through multiple wallets and chains with powerful visualisation tools. </p>

                  </div>

                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-38294a4d elementor-widget elementor-widget-icon-box" data-id="38294a4d" data-element_type="widget" data-e-type="widget" data-widget_type="icon-box.default">
              <div class="elementor-widget-container">
                <div class="elementor-icon-box-wrapper">

                  <div class="elementor-icon-box-content">

                    <h4 class="elementor-icon-box-title">
                      <span>
                        Identify real-world suspects </span>
                    </h4>

                    <p class="elementor-icon-box-description">
                      Link pseudonymous blockchain transactions to real-world organizations
                    </p>

                  </div>

                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-66937d9d elementor-widget elementor-widget-icon-box" data-id="66937d9d" data-element_type="widget" data-e-type="widget" data-widget_type="icon-box.default">
              <div class="elementor-widget-container">
                <div class="elementor-icon-box-wrapper">

                  <div class="elementor-icon-box-content">

                    <h4 class="elementor-icon-box-title">
                      <span>
                        Uncover network linking </span>
                    </h4>

                    <p class="elementor-icon-box-description">
                      Map connections between individuals, organisations, and wallets to reveal hidden networks. </p>

                  </div>

                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-fabbbf4 elementor-widget elementor-widget-icon-box" data-id="fabbbf4" data-element_type="widget" data-e-type="widget" data-widget_type="icon-box.default">
              <div class="elementor-widget-container">
                <div class="elementor-icon-box-wrapper">

                  <div class="elementor-icon-box-content">

                    <h4 class="elementor-icon-box-title">
                      <span>
                        Collect evidence for court </span>
                    </h4>

                    <p class="elementor-icon-box-description">
                      Create clear visualizations illustrating flow of funds and links between entities as evidence for court
                    </p>

                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="elementor-element elementor-element-916af00 e-flex e-con-boxed e-con e-parent" data-id="916af00" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-760af887 e-con-full e-flex e-con e-child" data-id="760af887" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-element elementor-element-64bce364 e-con-full e-flex e-con e-child" data-id="64bce364" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-6141a372 elementor-widget__width-inherit elementor-widget-tablet_extra__width-initial elementor-widget elementor-widget-heading" data-id="6141a372" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <h4 class="elementor-heading-title elementor-size-default">Build evidence for legal cases</h4>
                </div>
              </div>
              <div class="elementor-element elementor-element-6a88f67 elementor-widget elementor-widget-heading" data-id="6a88f67" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <p class="elementor-heading-title elementor-size-default">We provide expert witness testimony and evidential statements for use in criminal and civil legal cases.
                    <br><br>
                    We adapt our services on a case-by-case basis and always prioritize confidentiality and security.
                  </p>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-195a60bc e-con-full e-flex e-con e-child" data-id="195a60bc" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-1bf4bf1b elementor-widget elementor-widget-html" data-id="1bf4bf1b" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                  <svg xmlns="http://www.w3.org/2000/svg" width="450" viewBox="0 0 400 400" fill="none">
                    <g clip-path="url(#clip0_400_1743)">
                      <g filter="url(#filter0_dd_400_1743)">
                        <path d="M6 86.7969C6 74.7588 15.7588 65 27.7969 65H364.203C376.241 65 386 74.7588 386 86.7969V349.53C386 361.568 376.241 371.327 364.203 371.327H27.7969C15.7588 371.327 6 361.568 6 349.53V86.7969Z" fill="white" />
                        <path d="M27.7969 65.5449H364.203C375.94 65.5449 385.455 75.0597 385.455 86.7969V349.529C385.455 361.266 375.94 370.781 364.203 370.781H27.7969C16.0597 370.781 6.54492 361.266 6.54492 349.529V86.7969C6.54494 75.0598 16.0598 65.5449 27.7969 65.5449Z" stroke="#ECEFF3" stroke-width="1.08984" />
                      </g>
                      <path d="M33.9184 101.717C33.9184 101.066 33.9184 100.741 33.9877 100.473C34.176 99.7487 34.7247 99.1825 35.4272 98.9883C35.6861 98.9167 36.0016 98.9167 36.6326 98.9167C37.2637 98.9167 37.5792 98.9167 37.8381 98.9883C38.5406 99.1825 39.0893 99.7487 39.2776 100.473C39.3469 100.741 39.3469 101.066 39.3469 101.717M32.0184 111.519H41.2469C42.007 111.519 42.387 111.519 42.6773 111.366C42.9327 111.232 43.1403 111.018 43.2704 110.754C43.4184 110.455 43.4184 110.063 43.4184 109.278V103.958C43.4184 103.173 43.4184 102.781 43.2704 102.482C43.1403 102.218 42.9327 102.004 42.6773 101.87C42.387 101.717 42.007 101.717 41.2469 101.717H32.0184C31.2583 101.717 30.8782 101.717 30.5879 101.87C30.3326 102.004 30.125 102.218 29.9948 102.482C29.8469 102.781 29.8469 103.173 29.8469 103.958V109.278C29.8469 110.063 29.8469 110.455 29.9948 110.754C30.125 111.018 30.3326 111.232 30.5879 111.366C30.8782 111.519 31.2583 111.519 32.0184 111.519Z" stroke="#666666" stroke-width="1.2602" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M61.4587 111.07H56.5642V109.867L57.9155 109.339V101.05L56.5642 100.506V99.3034H61.4587V100.506L60.1238 101.05V109.339L61.4587 109.867V111.07ZM67.9064 101.973C68.8403 101.973 69.5764 102.231 70.1147 102.748C70.653 103.264 70.9222 104.099 70.9222 105.253V111.07H68.7304V105.665C68.7304 104.994 68.615 104.494 68.3843 104.165C68.1536 103.824 67.7911 103.654 67.2967 103.654C66.5606 103.654 66.0607 103.918 65.797 104.445C65.5334 104.961 65.4015 105.714 65.4015 106.703V111.07H63.2097V102.138H64.8907L65.2038 103.308H65.2862C65.4839 103 65.7146 102.748 65.9783 102.55C66.242 102.352 66.5386 102.209 66.8682 102.121C67.1978 102.023 67.5439 101.973 67.9064 101.973ZM75.279 111.07L72.0655 102.138H74.3561L75.9546 107.296C76.0315 107.505 76.092 107.735 76.1359 107.988C76.1908 108.23 76.2403 108.472 76.2842 108.713C76.3282 108.944 76.3502 109.147 76.3502 109.323H76.4161C76.438 109.136 76.4655 108.927 76.4985 108.697C76.5424 108.455 76.5973 108.213 76.6633 107.972C76.7292 107.73 76.7896 107.505 76.8445 107.296L78.4595 102.138H80.7502L77.5367 111.07H75.279ZM85.4526 101.973C86.2216 101.973 86.8808 102.138 87.4301 102.467C87.9904 102.786 88.4244 103.248 88.732 103.852C89.0396 104.445 89.1934 105.17 89.1934 106.027V107.082H83.7222C83.7442 107.895 83.9419 108.526 84.3155 108.977C84.7 109.416 85.2383 109.636 85.9305 109.636C86.4798 109.636 86.9687 109.581 87.3971 109.471C87.8256 109.35 88.2706 109.18 88.732 108.96V110.625C88.3145 110.834 87.8805 110.987 87.4301 111.086C86.9797 111.185 86.4248 111.235 85.7657 111.235C84.9307 111.235 84.1891 111.07 83.5409 110.74C82.9037 110.4 82.4038 109.889 82.0413 109.208C81.6787 108.526 81.4974 107.681 81.4974 106.67C81.4974 105.648 81.6622 104.791 81.9918 104.099C82.3214 103.396 82.7829 102.868 83.3761 102.517C83.9804 102.154 84.6725 101.973 85.4526 101.973ZM85.4855 103.506C84.9911 103.506 84.5901 103.687 84.2825 104.05C83.9859 104.401 83.8101 104.928 83.7552 105.632H87.117C87.117 105.214 87.0566 104.846 86.9357 104.527C86.8149 104.209 86.6336 103.962 86.3919 103.786C86.1612 103.599 85.859 103.506 85.4855 103.506ZM96.9505 108.483C96.9505 109.076 96.8187 109.581 96.555 109.999C96.2914 110.405 95.9013 110.713 95.385 110.922C94.8686 111.13 94.2204 111.235 93.4404 111.235C92.8471 111.235 92.3308 111.191 91.8913 111.103C91.4519 111.015 91.0289 110.878 90.6224 110.691V108.927C91.0618 109.136 91.5343 109.312 92.0396 109.455C92.556 109.598 93.0229 109.669 93.4404 109.669C93.9348 109.669 94.2918 109.581 94.5116 109.405C94.7313 109.23 94.8412 108.993 94.8412 108.697C94.8412 108.521 94.7917 108.362 94.6928 108.219C94.6049 108.076 94.4182 107.928 94.1325 107.774C93.8579 107.609 93.4569 107.406 92.9295 107.164C92.4132 106.933 91.9847 106.703 91.6441 106.472C91.3035 106.241 91.0454 105.967 90.8696 105.648C90.6938 105.318 90.6059 104.906 90.6059 104.412C90.6059 103.61 90.908 103.006 91.5123 102.599C92.1275 102.182 92.9295 101.973 93.9183 101.973C94.4566 101.973 94.9565 102.028 95.4179 102.138C95.8904 102.237 96.3628 102.402 96.8352 102.632L96.1925 104.165C95.9288 104.044 95.6596 103.94 95.385 103.852C95.1213 103.753 94.8631 103.676 94.6104 103.621C94.3687 103.566 94.127 103.539 93.8853 103.539C93.5008 103.539 93.2097 103.61 93.0119 103.753C92.8142 103.885 92.7153 104.077 92.7153 104.33C92.7153 104.505 92.7647 104.665 92.8636 104.808C92.9625 104.939 93.1493 105.077 93.4239 105.22C93.6986 105.362 94.0886 105.544 94.594 105.763C95.0993 105.961 95.5278 106.175 95.8794 106.406C96.2309 106.626 96.4946 106.9 96.6704 107.23C96.8572 107.56 96.9505 107.977 96.9505 108.483ZM102.27 109.57C102.511 109.57 102.742 109.548 102.962 109.504C103.193 109.449 103.407 109.389 103.605 109.323V110.872C103.374 110.971 103.094 111.053 102.764 111.119C102.435 111.196 102.066 111.235 101.66 111.235C101.155 111.235 100.704 111.152 100.309 110.987C99.9131 110.812 99.6 110.515 99.3693 110.098C99.1496 109.68 99.0397 109.098 99.0397 108.351V103.703H97.9191V102.797L99.1716 102.072L99.8307 100.177H101.215V102.138H103.522V103.703H101.215V108.334C101.215 108.752 101.308 109.065 101.495 109.274C101.693 109.471 101.951 109.57 102.27 109.57ZM107.421 102.138V111.07H105.246V102.138H107.421ZM106.35 98.6937C106.669 98.6937 106.943 98.776 107.174 98.9408C107.405 99.0947 107.52 99.3748 107.52 99.7813C107.52 100.177 107.405 100.462 107.174 100.638C106.943 100.803 106.669 100.885 106.35 100.885C106.01 100.885 105.724 100.803 105.493 100.638C105.262 100.462 105.147 100.177 105.147 99.7813C105.147 99.3748 105.262 99.0947 105.493 98.9408C105.724 98.776 106.01 98.6937 106.35 98.6937ZM112.618 101.973C113.167 101.973 113.645 102.083 114.052 102.303C114.458 102.522 114.799 102.852 115.073 103.291H115.139L115.337 102.138H117.183V111.136C117.183 111.982 117.029 112.69 116.721 113.262C116.414 113.844 115.952 114.283 115.337 114.58C114.733 114.877 113.964 115.025 113.03 115.025C112.404 115.025 111.832 114.981 111.316 114.893C110.811 114.816 110.327 114.679 109.866 114.481V112.767C110.185 112.91 110.509 113.031 110.838 113.13C111.179 113.24 111.53 113.322 111.893 113.377C112.255 113.432 112.64 113.459 113.046 113.459C113.684 113.459 114.167 113.267 114.497 112.883C114.837 112.498 115.008 111.949 115.008 111.235V111.004C115.008 110.839 115.013 110.647 115.024 110.427C115.046 110.207 115.062 110.032 115.073 109.9H115.008C114.744 110.361 114.414 110.702 114.019 110.922C113.623 111.13 113.145 111.235 112.585 111.235C111.585 111.235 110.794 110.828 110.212 110.015C109.641 109.202 109.355 108.071 109.355 106.62C109.355 105.643 109.487 104.808 109.751 104.115C110.014 103.423 110.388 102.896 110.871 102.533C111.366 102.16 111.948 101.973 112.618 101.973ZM113.277 103.67C112.904 103.67 112.591 103.786 112.338 104.017C112.096 104.236 111.909 104.566 111.778 105.005C111.646 105.445 111.58 105.994 111.58 106.653C111.58 107.62 111.723 108.351 112.008 108.845C112.294 109.339 112.722 109.587 113.294 109.587C113.623 109.587 113.903 109.543 114.134 109.455C114.365 109.356 114.552 109.202 114.694 108.993C114.837 108.774 114.947 108.499 115.024 108.169C115.101 107.829 115.139 107.422 115.139 106.95V106.637C115.139 105.923 115.073 105.351 114.942 104.923C114.821 104.483 114.623 104.165 114.348 103.967C114.074 103.769 113.717 103.67 113.277 103.67ZM123.129 101.973C124.205 101.973 125.029 102.226 125.601 102.731C126.172 103.226 126.458 104.006 126.458 105.071V111.07H124.925L124.496 109.834H124.431C124.189 110.152 123.942 110.422 123.689 110.641C123.436 110.85 123.145 110.998 122.816 111.086C122.486 111.185 122.09 111.235 121.629 111.235C121.135 111.235 120.69 111.136 120.294 110.938C119.899 110.74 119.586 110.438 119.355 110.032C119.124 109.614 119.009 109.092 119.009 108.466C119.009 107.543 119.327 106.851 119.965 106.39C120.602 105.917 121.558 105.659 122.832 105.615L124.266 105.566V105.121C124.266 104.549 124.145 104.143 123.903 103.901C123.661 103.66 123.332 103.539 122.914 103.539C122.519 103.539 122.118 103.605 121.711 103.736C121.316 103.868 120.926 104.022 120.541 104.198L119.866 102.748C120.316 102.517 120.816 102.33 121.365 102.187C121.915 102.045 122.502 101.973 123.129 101.973ZM123.343 106.884C122.563 106.917 122.019 107.076 121.711 107.362C121.404 107.637 121.25 108.01 121.25 108.483C121.25 108.9 121.354 109.202 121.563 109.389C121.783 109.576 122.068 109.669 122.42 109.669C122.936 109.669 123.376 109.499 123.738 109.158C124.101 108.807 124.282 108.29 124.282 107.609V106.851L123.343 106.884ZM132.268 109.57C132.509 109.57 132.74 109.548 132.96 109.504C133.191 109.449 133.405 109.389 133.603 109.323V110.872C133.372 110.971 133.092 111.053 132.762 111.119C132.433 111.196 132.064 111.235 131.658 111.235C131.153 111.235 130.702 111.152 130.307 110.987C129.911 110.812 129.598 110.515 129.367 110.098C129.148 109.68 129.038 109.098 129.038 108.351V103.703H127.917V102.797L129.17 102.072L129.829 100.177H131.213V102.138H133.52V103.703H131.213V108.334C131.213 108.752 131.306 109.065 131.493 109.274C131.691 109.471 131.949 109.57 132.268 109.57ZM137.419 102.138V111.07H135.244V102.138H137.419ZM136.348 98.6937C136.667 98.6937 136.941 98.776 137.172 98.9408C137.403 99.0947 137.518 99.3748 137.518 99.7813C137.518 100.177 137.403 100.462 137.172 100.638C136.941 100.803 136.667 100.885 136.348 100.885C136.008 100.885 135.722 100.803 135.491 100.638C135.26 100.462 135.145 100.177 135.145 99.7813C135.145 99.3748 135.26 99.0947 135.491 98.9408C135.722 98.776 136.008 98.6937 136.348 98.6937ZM147.477 106.587C147.477 107.334 147.384 107.994 147.197 108.565C147.011 109.136 146.736 109.625 146.373 110.032C146.022 110.427 145.593 110.729 145.088 110.938C144.583 111.136 144.017 111.235 143.391 111.235C142.808 111.235 142.264 111.136 141.759 110.938C141.265 110.729 140.836 110.427 140.474 110.032C140.122 109.625 139.847 109.136 139.65 108.565C139.452 107.994 139.353 107.334 139.353 106.587C139.353 105.599 139.512 104.764 139.831 104.082C140.161 103.39 140.633 102.868 141.248 102.517C141.863 102.154 142.594 101.973 143.44 101.973C144.231 101.973 144.929 102.154 145.533 102.517C146.137 102.868 146.61 103.39 146.95 104.082C147.302 104.764 147.477 105.599 147.477 106.587ZM141.578 106.587C141.578 107.214 141.644 107.752 141.776 108.202C141.907 108.642 142.105 108.977 142.369 109.208C142.643 109.438 142.995 109.554 143.424 109.554C143.852 109.554 144.198 109.438 144.462 109.208C144.736 108.977 144.934 108.642 145.055 108.202C145.187 107.752 145.253 107.214 145.253 106.587C145.253 105.95 145.187 105.417 145.055 104.989C144.923 104.549 144.72 104.22 144.445 104C144.182 103.769 143.835 103.654 143.407 103.654C142.759 103.654 142.292 103.907 142.006 104.412C141.721 104.917 141.578 105.643 141.578 106.587ZM154.086 101.973C155.02 101.973 155.756 102.231 156.295 102.748C156.833 103.264 157.102 104.099 157.102 105.253V111.07H154.91V105.665C154.91 104.994 154.795 104.494 154.564 104.165C154.334 103.824 153.971 103.654 153.477 103.654C152.74 103.654 152.241 103.918 151.977 104.445C151.713 104.961 151.581 105.714 151.581 106.703V111.07H149.39V102.138H151.071L151.384 103.308H151.466C151.664 103 151.895 102.748 152.158 102.55C152.422 102.352 152.719 102.209 153.048 102.121C153.378 102.023 153.724 101.973 154.086 101.973ZM167.015 111.235C166.191 111.235 165.477 111.075 164.872 110.757C164.279 110.427 163.818 109.927 163.488 109.257C163.17 108.576 163.01 107.708 163.01 106.653C163.01 105.555 163.186 104.665 163.538 103.984C163.9 103.291 164.395 102.786 165.021 102.467C165.658 102.138 166.378 101.973 167.18 101.973C167.685 101.973 168.157 102.028 168.597 102.138C169.047 102.248 169.421 102.38 169.717 102.533L169.058 104.132C168.762 104.011 168.465 103.907 168.168 103.819C167.872 103.731 167.575 103.687 167.278 103.687C166.828 103.687 166.455 103.797 166.158 104.017C165.861 104.236 165.631 104.566 165.466 105.005C165.312 105.434 165.235 105.978 165.235 106.637C165.235 107.274 165.312 107.807 165.466 108.235C165.631 108.664 165.861 108.988 166.158 109.208C166.455 109.416 166.817 109.521 167.246 109.521C167.674 109.521 168.07 109.46 168.432 109.339C168.806 109.219 169.157 109.054 169.487 108.845V110.641C169.146 110.85 168.784 110.998 168.399 111.086C168.015 111.185 167.553 111.235 167.015 111.235ZM174.949 101.973C176.026 101.973 176.85 102.226 177.421 102.731C177.992 103.226 178.278 104.006 178.278 105.071V111.07H176.745L176.317 109.834H176.251C176.009 110.152 175.762 110.422 175.51 110.641C175.257 110.85 174.966 110.998 174.636 111.086C174.307 111.185 173.911 111.235 173.45 111.235C172.955 111.235 172.51 111.136 172.115 110.938C171.719 110.74 171.406 110.438 171.175 110.032C170.945 109.614 170.829 109.092 170.829 108.466C170.829 107.543 171.148 106.851 171.785 106.39C172.422 105.917 173.378 105.659 174.653 105.615L176.086 105.566V105.121C176.086 104.549 175.965 104.143 175.724 103.901C175.482 103.66 175.152 103.539 174.735 103.539C174.339 103.539 173.938 103.605 173.532 103.736C173.136 103.868 172.746 104.022 172.362 104.198L171.686 102.748C172.137 102.517 172.637 102.33 173.186 102.187C173.735 102.045 174.323 101.973 174.949 101.973ZM175.163 106.884C174.383 106.917 173.84 107.076 173.532 107.362C173.224 107.637 173.071 108.01 173.071 108.483C173.071 108.9 173.175 109.202 173.384 109.389C173.603 109.576 173.889 109.669 174.241 109.669C174.757 109.669 175.196 109.499 175.559 109.158C175.922 108.807 176.103 108.29 176.103 107.609V106.851L175.163 106.884ZM186.478 108.483C186.478 109.076 186.346 109.581 186.082 109.999C185.819 110.405 185.429 110.713 184.912 110.922C184.396 111.13 183.748 111.235 182.968 111.235C182.374 111.235 181.858 111.191 181.419 111.103C180.979 111.015 180.556 110.878 180.15 110.691V108.927C180.589 109.136 181.062 109.312 181.567 109.455C182.083 109.598 182.55 109.669 182.968 109.669C183.462 109.669 183.819 109.581 184.039 109.405C184.259 109.23 184.368 108.993 184.368 108.697C184.368 108.521 184.319 108.362 184.22 108.219C184.132 108.076 183.945 107.928 183.66 107.774C183.385 107.609 182.984 107.406 182.457 107.164C181.94 106.933 181.512 106.703 181.171 106.472C180.831 106.241 180.573 105.967 180.397 105.648C180.221 105.318 180.133 104.906 180.133 104.412C180.133 103.61 180.435 103.006 181.04 102.599C181.655 102.182 182.457 101.973 183.446 101.973C183.984 101.973 184.484 102.028 184.945 102.138C185.418 102.237 185.89 102.402 186.362 102.632L185.72 104.165C185.456 104.044 185.187 103.94 184.912 103.852C184.649 103.753 184.39 103.676 184.138 103.621C183.896 103.566 183.654 103.539 183.413 103.539C183.028 103.539 182.737 103.61 182.539 103.753C182.341 103.885 182.243 104.077 182.243 104.33C182.243 104.505 182.292 104.665 182.391 104.808C182.49 104.939 182.677 105.077 182.951 105.22C183.226 105.362 183.616 105.544 184.121 105.763C184.627 105.961 185.055 106.175 185.407 106.406C185.758 106.626 186.022 106.9 186.198 107.23C186.384 107.56 186.478 107.977 186.478 108.483ZM191.814 101.973C192.583 101.973 193.242 102.138 193.791 102.467C194.351 102.786 194.785 103.248 195.093 103.852C195.401 104.445 195.554 105.17 195.554 106.027V107.082H190.083C190.105 107.895 190.303 108.526 190.676 108.977C191.061 109.416 191.599 109.636 192.291 109.636C192.841 109.636 193.33 109.581 193.758 109.471C194.187 109.35 194.632 109.18 195.093 108.96V110.625C194.675 110.834 194.241 110.987 193.791 111.086C193.341 111.185 192.786 111.235 192.127 111.235C191.292 111.235 190.55 111.07 189.902 110.74C189.265 110.4 188.765 109.889 188.402 109.208C188.04 108.526 187.858 107.681 187.858 106.67C187.858 105.648 188.023 104.791 188.353 104.099C188.682 103.396 189.144 102.868 189.737 102.517C190.341 102.154 191.033 101.973 191.814 101.973ZM191.846 103.506C191.352 103.506 190.951 103.687 190.643 104.05C190.347 104.401 190.171 104.928 190.116 105.632H193.478C193.478 105.214 193.418 104.846 193.297 104.527C193.176 104.209 192.995 103.962 192.753 103.786C192.522 103.599 192.22 103.506 191.846 103.506Z" fill="#181818" />
                      <path d="M219.92 104.598L217.513 102.19M210.592 111.519L212.629 111.292C212.878 111.265 213.002 111.251 213.118 111.213C213.221 111.18 213.32 111.133 213.41 111.073C213.512 111.006 213.601 110.917 213.778 110.74L221.726 102.792C222.391 102.127 222.391 101.049 221.726 100.385C221.061 99.7199 219.983 99.7199 219.319 100.385L211.37 108.333C211.193 108.51 211.105 108.598 211.038 108.7C210.978 108.791 210.931 108.889 210.897 108.992C210.86 109.109 210.846 109.233 210.818 109.482L210.592 111.519Z" stroke="#666666" stroke-width="1.2602" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M61.0991 126.084C60.6202 126.084 60.1875 126.168 59.8011 126.336C59.4146 126.496 59.0869 126.735 58.8181 127.055C58.5493 127.366 58.3434 127.748 58.2006 128.201C58.0578 128.647 57.9864 129.151 57.9864 129.714C57.9864 130.453 58.0998 131.096 58.3266 131.642C58.5619 132.188 58.9063 132.608 59.36 132.902C59.8221 133.196 60.3976 133.343 61.0865 133.343C61.4813 133.343 61.8552 133.31 62.208 133.242C62.5609 133.175 62.9054 133.091 63.2414 132.99V133.973C62.9054 134.099 62.5567 134.192 62.1954 134.25C61.8426 134.309 61.4183 134.339 60.9226 134.339C60.0069 134.339 59.2424 134.15 58.6291 133.772C58.0158 133.394 57.5537 132.856 57.2428 132.159C56.9404 131.461 56.7892 130.642 56.7892 129.701C56.7892 129.021 56.8816 128.399 57.0664 127.836C57.2596 127.273 57.5369 126.786 57.8982 126.374C58.2678 125.963 58.7215 125.647 59.2592 125.429C59.7969 125.202 60.4144 125.089 61.1117 125.089C61.5737 125.089 62.019 125.135 62.4475 125.227C62.876 125.32 63.2582 125.45 63.5943 125.618L63.1406 126.576C62.8634 126.45 62.5525 126.336 62.208 126.236C61.872 126.135 61.5023 126.084 61.0991 126.084ZM68.2046 127.332C68.3306 127.332 68.465 127.34 68.6078 127.357C68.759 127.366 68.8893 127.382 68.9985 127.408L68.8599 128.428C68.7506 128.403 68.6288 128.382 68.4944 128.365C68.3684 128.348 68.2466 128.34 68.1289 128.34C67.8685 128.34 67.6207 128.395 67.3854 128.504C67.1502 128.613 66.9401 128.769 66.7553 128.97C66.5705 129.163 66.4235 129.399 66.3142 129.676C66.2134 129.953 66.163 130.264 66.163 130.608V134.213H65.054V127.458H65.9614L66.0874 128.693H66.1378C66.2806 128.441 66.4529 128.214 66.6545 128.012C66.8561 127.802 67.0872 127.639 67.3476 127.521C67.6081 127.395 67.8937 127.332 68.2046 127.332ZM72.6223 127.332C73.202 127.332 73.6976 127.458 74.1093 127.71C74.5294 127.962 74.8486 128.319 75.0671 128.781C75.2939 129.235 75.4073 129.768 75.4073 130.382V131.05H70.7824C70.7992 131.814 70.9924 132.398 71.3621 132.801C71.7401 133.196 72.2652 133.394 72.9373 133.394C73.3658 133.394 73.7438 133.356 74.0715 133.28C74.4075 133.196 74.752 133.078 75.1049 132.927V133.898C74.7604 134.049 74.4201 134.158 74.0841 134.225C73.748 134.301 73.349 134.339 72.8869 134.339C72.2484 134.339 71.6813 134.208 71.1856 133.948C70.6983 133.688 70.3161 133.301 70.0388 132.789C69.77 132.268 69.6356 131.633 69.6356 130.886C69.6356 130.146 69.7574 129.512 70.001 128.983C70.2531 128.454 70.6017 128.046 71.047 127.76C71.5007 127.475 72.0258 127.332 72.6223 127.332ZM72.6097 128.239C72.0804 128.239 71.6603 128.412 71.3495 128.756C71.047 129.092 70.8664 129.562 70.8076 130.167H74.2479C74.2479 129.781 74.1891 129.445 74.0715 129.159C73.9539 128.874 73.7732 128.651 73.5296 128.491C73.2944 128.323 72.9877 128.239 72.6097 128.239ZM79.6851 127.345C80.5084 127.345 81.1175 127.525 81.5124 127.886C81.9073 128.248 82.1047 128.823 82.1047 129.613V134.213H81.2982L81.0839 133.255H81.0335C80.8403 133.499 80.6387 133.704 80.4286 133.872C80.227 134.032 79.9918 134.15 79.7229 134.225C79.4625 134.301 79.1432 134.339 78.7652 134.339C78.3619 134.339 77.9964 134.267 77.6688 134.124C77.3495 133.982 77.0975 133.763 76.9127 133.469C76.7278 133.167 76.6354 132.789 76.6354 132.335C76.6354 131.663 76.9001 131.146 77.4293 130.785C77.9586 130.415 78.7736 130.214 79.8741 130.18L81.0209 130.142V129.739C81.0209 129.176 80.8991 128.785 80.6555 128.567C80.4118 128.348 80.0674 128.239 79.6221 128.239C79.2692 128.239 78.9332 128.294 78.6139 128.403C78.2947 128.504 77.9964 128.622 77.7192 128.756L77.3789 127.924C77.673 127.765 78.0216 127.63 78.4249 127.521C78.8282 127.403 79.2482 127.345 79.6851 127.345ZM80.0128 130.949C79.1726 130.982 78.5887 131.117 78.2611 131.352C77.9418 131.587 77.7822 131.919 77.7822 132.348C77.7822 132.726 77.8956 133.003 78.1225 133.179C78.3577 133.356 78.6559 133.444 79.0172 133.444C79.5885 133.444 80.0632 133.288 80.4412 132.978C80.8193 132.658 81.0083 132.171 81.0083 131.516V130.911L80.0128 130.949ZM86.4467 133.431C86.6147 133.431 86.787 133.419 86.9634 133.394C87.1398 133.36 87.2826 133.326 87.3919 133.293V134.137C87.2742 134.196 87.1062 134.242 86.8878 134.276C86.6693 134.318 86.4593 134.339 86.2577 134.339C85.9048 134.339 85.5772 134.28 85.2747 134.162C84.9807 134.036 84.7412 133.822 84.5564 133.52C84.3716 133.217 84.2791 132.793 84.2791 132.247V128.315H83.3214V127.786L84.2917 127.345L84.7328 125.908H85.3881V127.458H87.3414V128.315H85.3881V132.222C85.3881 132.633 85.4847 132.94 85.678 133.141C85.8796 133.335 86.1358 133.431 86.4467 133.431ZM91.353 127.332C91.9327 127.332 92.4284 127.458 92.8401 127.71C93.2601 127.962 93.5794 128.319 93.7978 128.781C94.0247 129.235 94.1381 129.768 94.1381 130.382V131.05H89.5131C89.5299 131.814 89.7232 132.398 90.0928 132.801C90.4709 133.196 90.996 133.394 91.6681 133.394C92.0965 133.394 92.4746 133.356 92.8023 133.28C93.1383 133.196 93.4828 133.078 93.8356 132.927V133.898C93.4912 134.049 93.1509 134.158 92.8149 134.225C92.4788 134.301 92.0797 134.339 91.6177 134.339C90.9792 134.339 90.4121 134.208 89.9164 133.948C89.4291 133.688 89.0469 133.301 88.7696 132.789C88.5008 132.268 88.3663 131.633 88.3663 130.886C88.3663 130.146 88.4882 129.512 88.7318 128.983C88.9838 128.454 89.3325 128.046 89.7778 127.76C90.2314 127.475 90.7565 127.332 91.353 127.332ZM91.3404 128.239C90.8111 128.239 90.3911 128.412 90.0802 128.756C89.7778 129.092 89.5971 129.562 89.5383 130.167H92.9787C92.9787 129.781 92.9199 129.445 92.8023 129.159C92.6846 128.874 92.504 128.651 92.2604 128.491C92.0251 128.323 91.7185 128.239 91.3404 128.239ZM98.2521 134.339C97.4119 134.339 96.7398 134.049 96.2357 133.469C95.7316 132.881 95.4796 132.007 95.4796 130.848C95.4796 129.689 95.7316 128.815 96.2357 128.227C96.7482 127.63 97.4245 127.332 98.2647 127.332C98.6175 127.332 98.9242 127.378 99.1846 127.471C99.445 127.555 99.6719 127.672 99.8651 127.823C100.058 127.975 100.222 128.143 100.357 128.327H100.432C100.424 128.218 100.407 128.059 100.382 127.849C100.365 127.63 100.357 127.458 100.357 127.332V124.635H101.466V134.213H100.571L100.407 133.305H100.357C100.222 133.499 100.058 133.675 99.8651 133.835C99.6719 133.986 99.4408 134.108 99.172 134.2C98.9116 134.292 98.6049 134.339 98.2521 134.339ZM98.4285 133.419C99.1426 133.419 99.6425 133.225 99.9281 132.839C100.222 132.444 100.369 131.852 100.369 131.062V130.861C100.369 130.02 100.231 129.378 99.9533 128.932C99.6761 128.479 99.1636 128.252 98.4159 128.252C97.8194 128.252 97.3699 128.491 97.0675 128.97C96.7734 129.441 96.6264 130.075 96.6264 130.873C96.6264 131.68 96.7734 132.306 97.0675 132.751C97.3699 133.196 97.8236 133.419 98.4285 133.419ZM107.993 126.966C107.993 127.252 107.985 127.521 107.968 127.773C107.96 128.017 107.947 128.21 107.93 128.353H107.993C108.187 128.067 108.451 127.828 108.787 127.634C109.123 127.441 109.556 127.345 110.085 127.345C110.926 127.345 111.598 127.639 112.102 128.227C112.614 128.806 112.87 129.676 112.87 130.835C112.87 131.608 112.753 132.255 112.518 132.776C112.291 133.297 111.967 133.688 111.547 133.948C111.127 134.208 110.64 134.339 110.085 134.339C109.556 134.339 109.123 134.242 108.787 134.049C108.451 133.856 108.187 133.625 107.993 133.356H107.905L107.678 134.213H106.884V124.635H107.993V126.966ZM109.896 128.264C109.417 128.264 109.039 128.357 108.762 128.542C108.485 128.718 108.287 128.995 108.17 129.373C108.052 129.743 107.993 130.218 107.993 130.797V130.848C107.993 131.68 108.128 132.318 108.397 132.763C108.674 133.2 109.182 133.419 109.922 133.419C110.526 133.419 110.976 133.196 111.27 132.751C111.572 132.306 111.724 131.663 111.724 130.823C111.724 129.974 111.572 129.336 111.27 128.907C110.976 128.479 110.518 128.264 109.896 128.264ZM113.333 127.458H114.518L115.979 131.302C116.063 131.528 116.139 131.747 116.206 131.957C116.282 132.167 116.349 132.373 116.408 132.574C116.467 132.768 116.513 132.957 116.546 133.141H116.597C116.647 132.931 116.727 132.658 116.836 132.322C116.946 131.978 117.059 131.633 117.177 131.289L118.55 127.458H119.747L116.836 135.145C116.677 135.565 116.488 135.931 116.269 136.242C116.059 136.561 115.799 136.804 115.488 136.972C115.185 137.149 114.816 137.237 114.379 137.237C114.177 137.237 114.001 137.225 113.85 137.199C113.698 137.183 113.568 137.162 113.459 137.136V136.254C113.551 136.271 113.661 136.288 113.787 136.305C113.921 136.321 114.06 136.33 114.202 136.33C114.463 136.33 114.686 136.279 114.87 136.179C115.064 136.086 115.227 135.948 115.362 135.763C115.496 135.586 115.61 135.376 115.702 135.133L116.055 134.238L113.333 127.458ZM126.773 134.213H123.522V133.557L124.581 133.318V126.122L123.522 125.87V125.215H126.773V125.87L125.715 126.122V133.318L126.773 133.557V134.213ZM131.611 127.332C132.417 127.332 133.027 127.529 133.438 127.924C133.85 128.311 134.056 128.941 134.056 129.815V134.213H132.959V129.89C132.959 129.344 132.838 128.937 132.594 128.668C132.35 128.399 131.968 128.264 131.447 128.264C130.699 128.264 130.183 128.475 129.897 128.895C129.611 129.315 129.469 129.92 129.469 130.709V134.213H128.36V127.458H129.254L129.418 128.378H129.481C129.632 128.143 129.817 127.949 130.036 127.798C130.263 127.639 130.51 127.521 130.779 127.445C131.048 127.37 131.325 127.332 131.611 127.332ZM137.637 134.213L135.079 127.458H136.263L137.7 131.44C137.767 131.625 137.838 131.831 137.914 132.058C137.99 132.285 138.057 132.503 138.116 132.713C138.174 132.915 138.216 133.087 138.242 133.23H138.292C138.326 133.087 138.372 132.91 138.431 132.7C138.498 132.49 138.569 132.272 138.645 132.045C138.729 131.818 138.8 131.617 138.859 131.44L140.296 127.458H141.48L138.91 134.213H137.637ZM145.158 127.332C145.738 127.332 146.233 127.458 146.645 127.71C147.065 127.962 147.384 128.319 147.603 128.781C147.829 129.235 147.943 129.768 147.943 130.382V131.05H143.318C143.335 131.814 143.528 132.398 143.898 132.801C144.276 133.196 144.801 133.394 145.473 133.394C145.901 133.394 146.279 133.356 146.607 133.28C146.943 133.196 147.288 133.078 147.64 132.927V133.898C147.296 134.049 146.956 134.158 146.62 134.225C146.284 134.301 145.885 134.339 145.422 134.339C144.784 134.339 144.217 134.208 143.721 133.948C143.234 133.688 142.852 133.301 142.574 132.789C142.306 132.268 142.171 131.633 142.171 130.886C142.171 130.146 142.293 129.512 142.537 128.983C142.789 128.454 143.137 128.046 143.583 127.76C144.036 127.475 144.561 127.332 145.158 127.332ZM145.145 128.239C144.616 128.239 144.196 128.412 143.885 128.756C143.583 129.092 143.402 129.562 143.343 130.167H146.784C146.784 129.781 146.725 129.445 146.607 129.159C146.489 128.874 146.309 128.651 146.065 128.491C145.83 128.323 145.523 128.239 145.145 128.239ZM154.061 132.348C154.061 132.784 153.951 133.15 153.733 133.444C153.514 133.738 153.204 133.961 152.8 134.112C152.397 134.263 151.918 134.339 151.364 134.339C150.893 134.339 150.486 134.301 150.141 134.225C149.805 134.15 149.507 134.045 149.247 133.91V132.902C149.515 133.036 149.839 133.162 150.217 133.28C150.603 133.389 150.994 133.444 151.389 133.444C151.952 133.444 152.359 133.356 152.611 133.179C152.863 132.994 152.989 132.751 152.989 132.448C152.989 132.28 152.943 132.129 152.851 131.995C152.758 131.86 152.59 131.726 152.347 131.591C152.111 131.457 151.771 131.306 151.326 131.138C150.889 130.97 150.515 130.802 150.204 130.634C149.894 130.466 149.654 130.264 149.486 130.029C149.318 129.794 149.234 129.491 149.234 129.121C149.234 128.55 149.465 128.109 149.927 127.798C150.398 127.487 151.011 127.332 151.767 127.332C152.179 127.332 152.561 127.374 152.914 127.458C153.275 127.534 153.611 127.643 153.922 127.786L153.544 128.668C153.359 128.584 153.162 128.512 152.952 128.454C152.75 128.386 152.544 128.336 152.334 128.302C152.124 128.26 151.91 128.239 151.691 128.239C151.238 128.239 150.889 128.315 150.645 128.466C150.41 128.609 150.293 128.806 150.293 129.058C150.293 129.243 150.347 129.403 150.456 129.537C150.566 129.663 150.746 129.789 150.998 129.915C151.259 130.033 151.603 130.176 152.032 130.344C152.46 130.503 152.826 130.667 153.128 130.835C153.43 131.003 153.662 131.209 153.821 131.453C153.981 131.688 154.061 131.986 154.061 132.348ZM157.949 133.431C158.117 133.431 158.289 133.419 158.465 133.394C158.642 133.36 158.784 133.326 158.894 133.293V134.137C158.776 134.196 158.608 134.242 158.39 134.276C158.171 134.318 157.961 134.339 157.759 134.339C157.407 134.339 157.079 134.28 156.777 134.162C156.482 134.036 156.243 133.822 156.058 133.52C155.873 133.217 155.781 132.793 155.781 132.247V128.315H154.823V127.786L155.794 127.345L156.235 125.908H156.89V127.458H158.843V128.315H156.89V132.222C156.89 132.633 156.987 132.94 157.18 133.141C157.381 133.335 157.638 133.431 157.949 133.431ZM161.355 127.458V134.213H160.246V127.458H161.355ZM160.813 124.925C160.981 124.925 161.128 124.984 161.254 125.101C161.389 125.211 161.456 125.387 161.456 125.631C161.456 125.866 161.389 126.042 161.254 126.16C161.128 126.278 160.981 126.336 160.813 126.336C160.628 126.336 160.473 126.278 160.347 126.16C160.221 126.042 160.158 125.866 160.158 125.631C160.158 125.387 160.221 125.211 160.347 125.101C160.473 124.984 160.628 124.925 160.813 124.925ZM165.89 127.332C166.335 127.332 166.734 127.416 167.087 127.584C167.448 127.752 167.755 128.008 168.007 128.353H168.07L168.221 127.458H169.103V134.326C169.103 134.965 168.994 135.498 168.775 135.927C168.557 136.363 168.225 136.691 167.78 136.909C167.335 137.128 166.768 137.237 166.079 137.237C165.591 137.237 165.142 137.199 164.73 137.124C164.327 137.057 163.966 136.951 163.646 136.809V135.788C163.865 135.897 164.104 135.99 164.365 136.065C164.625 136.149 164.907 136.212 165.209 136.254C165.512 136.296 165.822 136.317 166.142 136.317C166.721 136.317 167.175 136.145 167.503 135.801C167.839 135.464 168.007 135.002 168.007 134.414V134.15C168.007 134.049 168.011 133.906 168.019 133.721C168.028 133.528 168.036 133.394 168.045 133.318H167.994C167.759 133.662 167.465 133.919 167.112 134.087C166.768 134.255 166.364 134.339 165.902 134.339C165.028 134.339 164.344 134.032 163.848 133.419C163.361 132.805 163.117 131.948 163.117 130.848C163.117 130.125 163.226 129.504 163.445 128.983C163.672 128.454 163.991 128.046 164.403 127.76C164.814 127.475 165.31 127.332 165.89 127.332ZM166.041 128.264C165.663 128.264 165.339 128.365 165.07 128.567C164.81 128.769 164.608 129.063 164.466 129.449C164.331 129.836 164.264 130.306 164.264 130.861C164.264 131.692 164.415 132.331 164.718 132.776C165.028 133.213 165.478 133.431 166.066 133.431C166.41 133.431 166.705 133.389 166.948 133.305C167.192 133.213 167.393 133.074 167.553 132.889C167.713 132.696 167.83 132.453 167.906 132.159C167.982 131.864 168.019 131.516 168.019 131.113V130.848C168.019 130.235 167.948 129.739 167.805 129.361C167.671 128.983 167.456 128.706 167.162 128.529C166.868 128.353 166.494 128.264 166.041 128.264ZM173.807 127.345C174.63 127.345 175.239 127.525 175.634 127.886C176.029 128.248 176.226 128.823 176.226 129.613V134.213H175.42L175.205 133.255H175.155C174.962 133.499 174.76 133.704 174.55 133.872C174.348 134.032 174.113 134.15 173.844 134.225C173.584 134.301 173.265 134.339 172.887 134.339C172.483 134.339 172.118 134.267 171.79 134.124C171.471 133.982 171.219 133.763 171.034 133.469C170.849 133.167 170.757 132.789 170.757 132.335C170.757 131.663 171.022 131.146 171.551 130.785C172.08 130.415 172.895 130.214 173.996 130.18L175.142 130.142V129.739C175.142 129.176 175.021 128.785 174.777 128.567C174.533 128.348 174.189 128.239 173.744 128.239C173.391 128.239 173.055 128.294 172.735 128.403C172.416 128.504 172.118 128.622 171.841 128.756L171.5 127.924C171.794 127.765 172.143 127.63 172.546 127.521C172.95 127.403 173.37 127.345 173.807 127.345ZM174.134 130.949C173.294 130.982 172.71 131.117 172.383 131.352C172.063 131.587 171.904 131.919 171.904 132.348C171.904 132.726 172.017 133.003 172.244 133.179C172.479 133.356 172.777 133.444 173.139 133.444C173.71 133.444 174.185 133.288 174.563 132.978C174.941 132.658 175.13 132.171 175.13 131.516V130.911L174.134 130.949ZM180.568 133.431C180.736 133.431 180.908 133.419 181.085 133.394C181.261 133.36 181.404 133.326 181.513 133.293V134.137C181.396 134.196 181.228 134.242 181.009 134.276C180.791 134.318 180.581 134.339 180.379 134.339C180.026 134.339 179.699 134.28 179.396 134.162C179.102 134.036 178.863 133.822 178.678 133.52C178.493 133.217 178.401 132.793 178.401 132.247V128.315H177.443V127.786L178.413 127.345L178.854 125.908H179.51V127.458H181.463V128.315H179.51V132.222C179.51 132.633 179.606 132.94 179.799 133.141C180.001 133.335 180.257 133.431 180.568 133.431ZM183.975 127.458V134.213H182.866V127.458H183.975ZM183.433 124.925C183.601 124.925 183.748 124.984 183.874 125.101C184.008 125.211 184.076 125.387 184.076 125.631C184.076 125.866 184.008 126.042 183.874 126.16C183.748 126.278 183.601 126.336 183.433 126.336C183.248 126.336 183.093 126.278 182.967 126.16C182.841 126.042 182.778 125.866 182.778 125.631C182.778 125.387 182.841 125.211 182.967 125.101C183.093 124.984 183.248 124.925 183.433 124.925ZM187.602 134.213L185.044 127.458H186.228L187.665 131.44C187.732 131.625 187.804 131.831 187.879 132.058C187.955 132.285 188.022 132.503 188.081 132.713C188.14 132.915 188.182 133.087 188.207 133.23H188.257C188.291 133.087 188.337 132.91 188.396 132.7C188.463 132.49 188.534 132.272 188.61 132.045C188.694 131.818 188.765 131.617 188.824 131.44L190.261 127.458H191.446L188.875 134.213H187.602ZM195.123 127.332C195.703 127.332 196.198 127.458 196.61 127.71C197.03 127.962 197.349 128.319 197.568 128.781C197.795 129.235 197.908 129.768 197.908 130.382V131.05H193.283C193.3 131.814 193.493 132.398 193.863 132.801C194.241 133.196 194.766 133.394 195.438 133.394C195.866 133.394 196.245 133.356 196.572 133.28C196.908 133.196 197.253 133.078 197.606 132.927V133.898C197.261 134.049 196.921 134.158 196.585 134.225C196.249 134.301 195.85 134.339 195.388 134.339C194.749 134.339 194.182 134.208 193.686 133.948C193.199 133.688 192.817 133.301 192.54 132.789C192.271 132.268 192.136 131.633 192.136 130.886C192.136 130.146 192.258 129.512 192.502 128.983C192.754 128.454 193.102 128.046 193.548 127.76C194.001 127.475 194.526 127.332 195.123 127.332ZM195.11 128.239C194.581 128.239 194.161 128.412 193.85 128.756C193.548 129.092 193.367 129.562 193.308 130.167H196.749C196.749 129.781 196.69 129.445 196.572 129.159C196.455 128.874 196.274 128.651 196.03 128.491C195.795 128.323 195.488 128.239 195.11 128.239ZM208.156 131.806C208.156 132.343 208.026 132.801 207.766 133.179C207.505 133.549 207.131 133.835 206.644 134.036C206.165 134.238 205.598 134.339 204.943 134.339C204.607 134.339 204.283 134.322 203.972 134.288C203.67 134.255 203.393 134.208 203.141 134.15C202.889 134.082 202.666 134.003 202.473 133.91V132.826C202.775 132.961 203.149 133.083 203.594 133.192C204.048 133.301 204.514 133.356 204.993 133.356C205.438 133.356 205.812 133.297 206.115 133.179C206.417 133.062 206.644 132.894 206.795 132.675C206.946 132.457 207.022 132.201 207.022 131.906C207.022 131.612 206.959 131.365 206.833 131.163C206.707 130.961 206.489 130.776 206.178 130.608C205.875 130.432 205.451 130.247 204.905 130.054C204.518 129.911 204.178 129.76 203.884 129.6C203.598 129.432 203.359 129.243 203.166 129.033C202.973 128.823 202.826 128.584 202.725 128.315C202.632 128.046 202.586 127.735 202.586 127.382C202.586 126.903 202.708 126.496 202.952 126.16C203.195 125.815 203.531 125.551 203.96 125.366C204.397 125.181 204.896 125.089 205.459 125.089C205.955 125.089 206.409 125.135 206.82 125.227C207.232 125.32 207.606 125.442 207.942 125.593L207.589 126.563C207.278 126.429 206.938 126.315 206.568 126.223C206.207 126.131 205.829 126.084 205.434 126.084C205.056 126.084 204.741 126.139 204.489 126.248C204.237 126.357 204.048 126.513 203.922 126.714C203.796 126.908 203.733 127.134 203.733 127.395C203.733 127.697 203.796 127.949 203.922 128.151C204.048 128.353 204.254 128.533 204.539 128.693C204.825 128.853 205.212 129.025 205.699 129.21C206.228 129.403 206.673 129.613 207.035 129.84C207.404 130.058 207.682 130.323 207.866 130.634C208.06 130.945 208.156 131.335 208.156 131.806ZM212.073 133.431C212.241 133.431 212.414 133.419 212.59 133.394C212.766 133.36 212.909 133.326 213.018 133.293V134.137C212.901 134.196 212.733 134.242 212.514 134.276C212.296 134.318 212.086 134.339 211.884 134.339C211.531 134.339 211.204 134.28 210.901 134.162C210.607 134.036 210.368 133.822 210.183 133.52C209.998 133.217 209.906 132.793 209.906 132.247V128.315H208.948V127.786L209.918 127.345L210.359 125.908H211.015V127.458H212.968V128.315H211.015V132.222C211.015 132.633 211.111 132.94 211.305 133.141C211.506 133.335 211.762 133.431 212.073 133.431ZM216.98 127.332C217.559 127.332 218.055 127.458 218.467 127.71C218.887 127.962 219.206 128.319 219.424 128.781C219.651 129.235 219.765 129.768 219.765 130.382V131.05H215.14C215.157 131.814 215.35 132.398 215.719 132.801C216.097 133.196 216.623 133.394 217.295 133.394C217.723 133.394 218.101 133.356 218.429 133.28C218.765 133.196 219.109 133.078 219.462 132.927V133.898C219.118 134.049 218.778 134.158 218.441 134.225C218.105 134.301 217.706 134.339 217.244 134.339C216.606 134.339 216.039 134.208 215.543 133.948C215.056 133.688 214.673 133.301 214.396 132.789C214.127 132.268 213.993 131.633 213.993 130.886C213.993 130.146 214.115 129.512 214.358 128.983C214.61 128.454 214.959 128.046 215.404 127.76C215.858 127.475 216.383 127.332 216.98 127.332ZM216.967 128.239C216.438 128.239 216.018 128.412 215.707 128.756C215.404 129.092 215.224 129.562 215.165 130.167H218.605C218.605 129.781 218.546 129.445 218.429 129.159C218.311 128.874 218.131 128.651 217.887 128.491C217.652 128.323 217.345 128.239 216.967 128.239ZM222.725 134.213L220.167 127.458H221.352L222.788 131.44C222.855 131.625 222.927 131.831 223.002 132.058C223.078 132.285 223.145 132.503 223.204 132.713C223.263 132.915 223.305 133.087 223.33 133.23H223.38C223.414 133.087 223.46 132.91 223.519 132.7C223.586 132.49 223.658 132.272 223.733 132.045C223.817 131.818 223.889 131.617 223.948 131.44L225.384 127.458H226.569L223.998 134.213H222.725ZM230.246 127.332C230.826 127.332 231.322 127.458 231.733 127.71C232.153 127.962 232.473 128.319 232.691 128.781C232.918 129.235 233.031 129.768 233.031 130.382V131.05H228.406C228.423 131.814 228.616 132.398 228.986 132.801C229.364 133.196 229.889 133.394 230.561 133.394C230.99 133.394 231.368 133.356 231.695 133.28C232.032 133.196 232.376 133.078 232.729 132.927V133.898C232.384 134.049 232.044 134.158 231.708 134.225C231.372 134.301 230.973 134.339 230.511 134.339C229.872 134.339 229.305 134.208 228.81 133.948C228.322 133.688 227.94 133.301 227.663 132.789C227.394 132.268 227.26 131.633 227.26 130.886C227.26 130.146 227.381 129.512 227.625 128.983C227.877 128.454 228.226 128.046 228.671 127.76C229.125 127.475 229.65 127.332 230.246 127.332ZM230.234 128.239C229.704 128.239 229.284 128.412 228.973 128.756C228.671 129.092 228.49 129.562 228.432 130.167H231.872C231.872 129.781 231.813 129.445 231.695 129.159C231.578 128.874 231.397 128.651 231.154 128.491C230.918 128.323 230.612 128.239 230.234 128.239ZM238.002 127.332C238.809 127.332 239.418 127.529 239.829 127.924C240.241 128.311 240.447 128.941 240.447 129.815V134.213H239.351V129.89C239.351 129.344 239.229 128.937 238.985 128.668C238.742 128.399 238.359 128.264 237.838 128.264C237.091 128.264 236.574 128.475 236.288 128.895C236.003 129.315 235.86 129.92 235.86 130.709V134.213H234.751V127.458H235.646L235.809 128.378H235.872C236.024 128.143 236.208 127.949 236.427 127.798C236.654 127.639 236.902 127.521 237.17 127.445C237.439 127.37 237.717 127.332 238.002 127.332ZM251.687 130.823C251.687 131.386 251.612 131.885 251.46 132.322C251.317 132.751 251.107 133.116 250.83 133.419C250.561 133.721 250.229 133.952 249.835 134.112C249.448 134.263 249.016 134.339 248.537 134.339C248.091 134.339 247.68 134.263 247.302 134.112C246.924 133.952 246.596 133.721 246.319 133.419C246.041 133.116 245.823 132.751 245.663 132.322C245.512 131.885 245.437 131.386 245.437 130.823C245.437 130.075 245.563 129.445 245.815 128.932C246.067 128.412 246.428 128.017 246.898 127.748C247.369 127.471 247.928 127.332 248.574 127.332C249.188 127.332 249.725 127.471 250.187 127.748C250.658 128.017 251.023 128.412 251.284 128.932C251.553 129.445 251.687 130.075 251.687 130.823ZM246.583 130.823C246.583 131.352 246.651 131.814 246.785 132.209C246.928 132.595 247.146 132.894 247.44 133.104C247.734 133.314 248.108 133.419 248.562 133.419C249.016 133.419 249.389 133.314 249.683 133.104C249.977 132.894 250.192 132.595 250.326 132.209C250.469 131.814 250.54 131.352 250.54 130.823C250.54 130.285 250.469 129.827 250.326 129.449C250.183 129.071 249.965 128.781 249.671 128.58C249.385 128.369 249.011 128.264 248.549 128.264C247.86 128.264 247.36 128.491 247.05 128.945C246.739 129.399 246.583 130.025 246.583 130.823ZM256.696 127.332C257.503 127.332 258.112 127.529 258.523 127.924C258.935 128.311 259.141 128.941 259.141 129.815V134.213H258.044V129.89C258.044 129.344 257.923 128.937 257.679 128.668C257.435 128.399 257.053 128.264 256.532 128.264C255.784 128.264 255.268 128.475 254.982 128.895C254.697 129.315 254.554 129.92 254.554 130.709V134.213H253.445V127.458H254.339L254.503 128.378H254.566C254.718 128.143 254.902 127.949 255.121 127.798C255.348 127.639 255.595 127.521 255.864 127.445C256.133 127.37 256.41 127.332 256.696 127.332ZM268.629 134.213L265.668 126.324H265.617C265.634 126.492 265.647 126.706 265.655 126.966C265.672 127.227 265.685 127.513 265.693 127.823C265.701 128.126 265.706 128.437 265.706 128.756V134.213H264.66V125.215H266.336L269.108 132.587H269.159L271.981 125.215H273.645V134.213H272.523V128.68C272.523 128.386 272.528 128.096 272.536 127.811C272.544 127.517 272.557 127.244 272.574 126.992C272.591 126.731 272.603 126.513 272.612 126.336H272.561L269.562 134.213H268.629ZM278.5 127.345C279.323 127.345 279.932 127.525 280.327 127.886C280.722 128.248 280.919 128.823 280.919 129.613V134.213H280.113L279.898 133.255H279.848C279.655 133.499 279.453 133.704 279.243 133.872C279.041 134.032 278.806 134.15 278.537 134.225C278.277 134.301 277.958 134.339 277.58 134.339C277.176 134.339 276.811 134.267 276.483 134.124C276.164 133.982 275.912 133.763 275.727 133.469C275.542 133.167 275.45 132.789 275.45 132.335C275.45 131.663 275.714 131.146 276.244 130.785C276.773 130.415 277.588 130.214 278.689 130.18L279.835 130.142V129.739C279.835 129.176 279.714 128.785 279.47 128.567C279.226 128.348 278.882 128.239 278.437 128.239C278.084 128.239 277.748 128.294 277.428 128.403C277.109 128.504 276.811 128.622 276.534 128.756L276.193 127.924C276.487 127.765 276.836 127.63 277.239 127.521C277.643 127.403 278.063 127.345 278.5 127.345ZM278.827 130.949C277.987 130.982 277.403 131.117 277.076 131.352C276.756 131.587 276.597 131.919 276.597 132.348C276.597 132.726 276.71 133.003 276.937 133.179C277.172 133.356 277.47 133.444 277.832 133.444C278.403 133.444 278.878 133.288 279.256 132.978C279.634 132.658 279.823 132.171 279.823 131.516V130.911L278.827 130.949ZM281.947 127.458H283.131L284.593 131.302C284.677 131.528 284.753 131.747 284.82 131.957C284.896 132.167 284.963 132.373 285.022 132.574C285.08 132.768 285.127 132.957 285.16 133.141H285.211C285.261 132.931 285.341 132.658 285.45 132.322C285.559 131.978 285.673 131.633 285.79 131.289L287.164 127.458H288.361L285.45 135.145C285.291 135.565 285.102 135.931 284.883 136.242C284.673 136.561 284.413 136.804 284.102 136.972C283.799 137.149 283.43 137.237 282.993 137.237C282.791 137.237 282.615 137.225 282.463 137.199C282.312 137.183 282.182 137.162 282.073 137.136V136.254C282.165 136.271 282.274 136.288 282.4 136.305C282.535 136.321 282.674 136.33 282.816 136.33C283.077 136.33 283.299 136.279 283.484 136.179C283.677 136.086 283.841 135.948 283.976 135.763C284.11 135.586 284.224 135.376 284.316 135.133L284.669 134.238L281.947 127.458ZM298.185 134.213H292.237V133.293L294.593 130.911C295.047 130.457 295.429 130.054 295.74 129.701C296.051 129.348 296.286 129.004 296.446 128.668C296.605 128.323 296.685 127.949 296.685 127.546C296.685 127.05 296.538 126.677 296.244 126.425C295.95 126.164 295.568 126.034 295.097 126.034C294.661 126.034 294.274 126.11 293.938 126.261C293.61 126.412 293.274 126.622 292.93 126.891L292.338 126.147C292.573 125.946 292.829 125.765 293.106 125.605C293.392 125.446 293.699 125.32 294.026 125.227C294.362 125.135 294.719 125.089 295.097 125.089C295.66 125.089 296.143 125.185 296.547 125.379C296.95 125.572 297.261 125.849 297.479 126.21C297.706 126.563 297.819 126.987 297.819 127.483C297.819 127.836 297.765 128.172 297.656 128.491C297.546 128.802 297.391 129.109 297.189 129.411C296.988 129.714 296.744 130.02 296.458 130.331C296.173 130.642 295.858 130.966 295.513 131.302L293.636 133.154V133.204H298.185V134.213ZM302.309 128.693C302.922 128.693 303.456 128.798 303.91 129.008C304.363 129.218 304.712 129.52 304.956 129.915C305.208 130.302 305.334 130.776 305.334 131.339C305.334 131.961 305.199 132.499 304.93 132.952C304.662 133.398 304.275 133.742 303.771 133.986C303.275 134.221 302.675 134.339 301.969 134.339C301.507 134.339 301.07 134.297 300.658 134.213C300.255 134.129 299.915 134.007 299.637 133.847V132.801C299.94 132.986 300.305 133.133 300.734 133.242C301.171 133.343 301.587 133.394 301.981 133.394C302.427 133.394 302.813 133.326 303.141 133.192C303.477 133.049 303.737 132.835 303.922 132.549C304.107 132.255 304.199 131.89 304.199 131.453C304.199 130.865 304.019 130.415 303.658 130.104C303.296 129.785 302.725 129.626 301.944 129.626C301.708 129.626 301.44 129.647 301.137 129.689C300.835 129.731 300.591 129.773 300.406 129.815L299.852 129.462L300.192 125.215H304.704V126.223H301.137L300.923 128.832C301.066 128.806 301.259 128.777 301.503 128.743C301.746 128.71 302.015 128.693 302.309 128.693ZM308.475 132.889C308.399 133.183 308.303 133.503 308.185 133.847C308.067 134.192 307.937 134.532 307.794 134.868C307.66 135.212 307.526 135.536 307.391 135.838H306.572C306.656 135.519 306.736 135.175 306.811 134.805C306.895 134.444 306.971 134.087 307.038 133.734C307.105 133.373 307.16 133.045 307.202 132.751H308.387L308.475 132.889ZM319.254 134.213H313.306V133.293L315.662 130.911C316.116 130.457 316.498 130.054 316.809 129.701C317.12 129.348 317.355 129.004 317.515 128.668C317.675 128.323 317.754 127.949 317.754 127.546C317.754 127.05 317.607 126.677 317.313 126.425C317.019 126.164 316.637 126.034 316.166 126.034C315.73 126.034 315.343 126.11 315.007 126.261C314.679 126.412 314.343 126.622 313.999 126.891L313.407 126.147C313.642 125.946 313.898 125.765 314.175 125.605C314.461 125.446 314.768 125.32 315.095 125.227C315.431 125.135 315.788 125.089 316.166 125.089C316.729 125.089 317.212 125.185 317.616 125.379C318.019 125.572 318.33 125.849 318.548 126.21C318.775 126.563 318.888 126.987 318.888 127.483C318.888 127.836 318.834 128.172 318.725 128.491C318.615 128.802 318.46 129.109 318.258 129.411C318.057 129.714 317.813 130.02 317.527 130.331C317.242 130.642 316.927 130.966 316.582 131.302L314.705 133.154V133.204H319.254V134.213ZM326.503 129.701C326.503 130.432 326.449 131.083 326.34 131.654C326.23 132.226 326.054 132.713 325.81 133.116C325.575 133.511 325.264 133.814 324.878 134.024C324.5 134.234 324.042 134.339 323.504 134.339C322.832 134.339 322.273 134.154 321.828 133.784C321.391 133.415 321.064 132.885 320.845 132.196C320.635 131.499 320.53 130.667 320.53 129.701C320.53 128.727 320.627 127.895 320.82 127.206C321.022 126.517 321.341 125.992 321.778 125.631C322.215 125.261 322.79 125.076 323.504 125.076C324.176 125.076 324.735 125.261 325.18 125.631C325.626 125.992 325.957 126.517 326.176 127.206C326.394 127.895 326.503 128.727 326.503 129.701ZM321.639 129.701C321.639 130.524 321.698 131.209 321.816 131.755C321.942 132.301 322.139 132.713 322.408 132.99C322.685 133.259 323.051 133.394 323.504 133.394C323.958 133.394 324.319 133.259 324.588 132.99C324.865 132.721 325.067 132.314 325.193 131.768C325.319 131.213 325.382 130.524 325.382 129.701C325.382 128.878 325.319 128.197 325.193 127.66C325.067 127.113 324.865 126.706 324.588 126.437C324.319 126.16 323.958 126.021 323.504 126.021C323.051 126.021 322.685 126.16 322.408 126.437C322.139 126.706 321.942 127.113 321.816 127.66C321.698 128.197 321.639 128.878 321.639 129.701ZM333.677 134.213H327.729V133.293L330.086 130.911C330.539 130.457 330.922 130.054 331.233 129.701C331.543 129.348 331.779 129.004 331.938 128.668C332.098 128.323 332.178 127.949 332.178 127.546C332.178 127.05 332.031 126.677 331.737 126.425C331.443 126.164 331.06 126.034 330.59 126.034C330.153 126.034 329.767 126.11 329.431 126.261C329.103 126.412 328.767 126.622 328.422 126.891L327.83 126.147C328.065 125.946 328.322 125.765 328.599 125.605C328.884 125.446 329.191 125.32 329.519 125.227C329.855 125.135 330.212 125.089 330.59 125.089C331.153 125.089 331.636 125.185 332.039 125.379C332.442 125.572 332.753 125.849 332.972 126.21C333.199 126.563 333.312 126.987 333.312 127.483C333.312 127.836 333.257 128.172 333.148 128.491C333.039 128.802 332.883 129.109 332.682 129.411C332.48 129.714 332.237 130.02 331.951 130.331C331.665 130.642 331.35 130.966 331.006 131.302L329.128 133.154V133.204H333.677V134.213ZM340.927 129.701C340.927 130.432 340.872 131.083 340.763 131.654C340.654 132.226 340.477 132.713 340.234 133.116C339.999 133.511 339.688 133.814 339.301 134.024C338.923 134.234 338.465 134.339 337.928 134.339C337.256 134.339 336.697 134.154 336.252 133.784C335.815 133.415 335.487 132.885 335.269 132.196C335.059 131.499 334.954 130.667 334.954 129.701C334.954 128.727 335.05 127.895 335.243 127.206C335.445 126.517 335.764 125.992 336.201 125.631C336.638 125.261 337.213 125.076 337.928 125.076C338.6 125.076 339.158 125.261 339.604 125.631C340.049 125.992 340.381 126.517 340.599 127.206C340.818 127.895 340.927 128.727 340.927 129.701ZM336.063 129.701C336.063 130.524 336.121 131.209 336.239 131.755C336.365 132.301 336.562 132.713 336.831 132.99C337.108 133.259 337.474 133.394 337.928 133.394C338.381 133.394 338.743 133.259 339.011 132.99C339.289 132.721 339.49 132.314 339.616 131.768C339.742 131.213 339.805 130.524 339.805 129.701C339.805 128.878 339.742 128.197 339.616 127.66C339.49 127.113 339.289 126.706 339.011 126.437C338.743 126.16 338.381 126.021 337.928 126.021C337.474 126.021 337.108 126.16 336.831 126.437C336.562 126.706 336.365 127.113 336.239 127.66C336.121 128.197 336.063 128.878 336.063 129.701Z" fill="#181818" />
                      <rect x="28" y="161" width="336" height="188" rx="11.6327" fill="#F6F6F6" />
                      <path d="M60.8964 190.51L59.7293 187.511H55.8886L54.735 190.51H53.5L57.2864 180.78H58.3857L62.1586 190.51H60.8964ZM58.2771 183.494C58.25 183.421 58.2048 183.29 58.1414 183.1C58.0781 182.91 58.0148 182.716 57.9514 182.517C57.8971 182.309 57.8519 182.15 57.8157 182.042C57.7705 182.223 57.7207 182.408 57.6664 182.598C57.6212 182.779 57.5714 182.946 57.5171 183.1C57.4719 183.254 57.4312 183.385 57.395 183.494L56.2957 186.425H59.3629L58.2771 183.494ZM65.8998 190.646C64.9951 190.646 64.2713 190.334 63.7284 189.71C63.1855 189.076 62.9141 188.135 62.9141 186.887C62.9141 185.638 63.1855 184.697 63.7284 184.064C64.2803 183.421 65.0086 183.1 65.9134 183.1C66.2934 183.1 66.6236 183.15 66.9041 183.25C67.1846 183.34 67.4289 183.467 67.637 183.63C67.8451 183.792 68.0215 183.973 68.1663 184.172H68.2477C68.2386 184.055 68.2205 183.883 68.1934 183.657C68.1753 183.421 68.1663 183.236 68.1663 183.1V180.196H69.3605V190.51H68.397L68.2205 189.533H68.1663C68.0215 189.741 67.8451 189.931 67.637 190.103C67.4289 190.266 67.1801 190.397 66.8905 190.497C66.6101 190.596 66.2798 190.646 65.8998 190.646ZM66.0898 189.655C66.8589 189.655 67.3972 189.447 67.7048 189.031C68.0215 188.606 68.1798 187.968 68.1798 187.117V186.9C68.1798 185.995 68.0305 185.303 67.732 184.824C67.4334 184.335 66.8815 184.091 66.0763 184.091C65.4339 184.091 64.9498 184.349 64.6241 184.865C64.3075 185.371 64.1491 186.054 64.1491 186.914C64.1491 187.782 64.3075 188.456 64.6241 188.936C64.9498 189.415 65.4384 189.655 66.0898 189.655ZM74.2494 190.646C73.3447 190.646 72.6209 190.334 72.078 189.71C71.5352 189.076 71.2637 188.135 71.2637 186.887C71.2637 185.638 71.5352 184.697 72.078 184.064C72.6299 183.421 73.3583 183.1 74.263 183.1C74.643 183.1 74.9733 183.15 75.2537 183.25C75.5342 183.34 75.7785 183.467 75.9866 183.63C76.1947 183.792 76.3711 183.973 76.5159 184.172H76.5973C76.5883 184.055 76.5702 183.883 76.543 183.657C76.5249 183.421 76.5159 183.236 76.5159 183.1V180.196H77.7102V190.51H76.7466L76.5702 189.533H76.5159C76.3711 189.741 76.1947 189.931 75.9866 190.103C75.7785 190.266 75.5297 190.397 75.2402 190.497C74.9597 190.596 74.6294 190.646 74.2494 190.646ZM74.4394 189.655C75.2085 189.655 75.7468 189.447 76.0544 189.031C76.3711 188.606 76.5294 187.968 76.5294 187.117V186.9C76.5294 185.995 76.3802 185.303 76.0816 184.824C75.783 184.335 75.2311 184.091 74.4259 184.091C73.7835 184.091 73.2994 184.349 72.9737 184.865C72.6571 185.371 72.4987 186.054 72.4987 186.914C72.4987 187.782 72.6571 188.456 72.9737 188.936C73.2994 189.415 73.788 189.655 74.4394 189.655ZM83.4133 183.1C83.5491 183.1 83.6938 183.109 83.8476 183.127C84.0105 183.136 84.1507 183.155 84.2683 183.182L84.1191 184.281C84.0014 184.254 83.8702 184.231 83.7255 184.213C83.5898 184.195 83.4586 184.186 83.3319 184.186C83.0514 184.186 82.7845 184.245 82.5312 184.362C82.2779 184.48 82.0517 184.647 81.8526 184.865C81.6536 185.073 81.4952 185.326 81.3776 185.625C81.2691 185.923 81.2148 186.258 81.2148 186.629V190.51H80.0205V183.236H80.9976L81.1333 184.566H81.1876C81.3414 184.295 81.5269 184.05 81.7441 183.833C81.9612 183.607 82.21 183.43 82.4905 183.304C82.771 183.168 83.0786 183.1 83.4133 183.1ZM88.1709 183.1C88.7952 183.1 89.329 183.236 89.7723 183.507C90.2247 183.779 90.5685 184.163 90.8037 184.661C91.048 185.15 91.1702 185.724 91.1702 186.385V187.104H86.1894C86.2075 187.927 86.4156 188.556 86.8137 188.99C87.2209 189.415 87.7863 189.628 88.5102 189.628C88.9716 189.628 89.3787 189.587 89.7316 189.506C90.0935 189.415 90.4644 189.289 90.8444 189.126V190.171C90.4735 190.334 90.1071 190.451 89.7452 190.524C89.3832 190.605 88.9535 190.646 88.4559 190.646C87.7682 190.646 87.1575 190.506 86.6237 190.225C86.099 189.945 85.6873 189.529 85.3887 188.977C85.0992 188.416 84.9544 187.733 84.9544 186.927C84.9544 186.131 85.0856 185.448 85.348 184.878C85.6194 184.308 85.9949 183.869 86.4744 183.562C86.963 183.254 87.5285 183.1 88.1709 183.1ZM88.1573 184.077C87.5873 184.077 87.1349 184.263 86.8002 184.634C86.4744 184.996 86.2799 185.502 86.2166 186.154H89.9216C89.9216 185.738 89.8582 185.376 89.7316 185.068C89.6049 184.76 89.4104 184.521 89.148 184.349C88.8947 184.168 88.5644 184.077 88.1573 184.077ZM97.7584 188.502C97.7584 188.972 97.6408 189.366 97.4056 189.682C97.1704 189.999 96.8356 190.239 96.4013 190.402C95.967 190.565 95.4513 190.646 94.8542 190.646C94.3475 190.646 93.9087 190.605 93.5377 190.524C93.1758 190.442 92.8546 190.329 92.5742 190.185V189.099C92.8637 189.244 93.212 189.379 93.6192 189.506C94.0354 189.624 94.4561 189.682 94.8813 189.682C95.4875 189.682 95.9263 189.587 96.1977 189.397C96.4692 189.198 96.6049 188.936 96.6049 188.61C96.6049 188.429 96.5551 188.266 96.4556 188.122C96.3561 187.977 96.1751 187.832 95.9127 187.687C95.6594 187.543 95.293 187.38 94.8134 187.199C94.343 187.018 93.9404 186.837 93.6056 186.656C93.2708 186.475 93.013 186.258 92.832 186.005C92.6511 185.751 92.5606 185.425 92.5606 185.027C92.5606 184.412 92.8094 183.937 93.307 183.602C93.8137 183.268 94.4742 183.1 95.2884 183.1C95.7318 183.1 96.1434 183.145 96.5234 183.236C96.9125 183.317 97.2744 183.435 97.6092 183.589L97.202 184.539C97.003 184.448 96.7904 184.371 96.5642 184.308C96.347 184.236 96.1254 184.181 95.8992 184.145C95.673 184.1 95.4423 184.077 95.207 184.077C94.7184 184.077 94.343 184.159 94.0806 184.322C93.8273 184.475 93.7006 184.688 93.7006 184.96C93.7006 185.159 93.7594 185.33 93.877 185.475C93.9946 185.611 94.1892 185.747 94.4606 185.882C94.7411 186.009 95.112 186.163 95.5734 186.344C96.0349 186.516 96.4284 186.692 96.7542 186.873C97.0799 187.054 97.3287 187.276 97.5006 187.538C97.6725 187.791 97.7584 188.113 97.7584 188.502ZM104.253 188.502C104.253 188.972 104.135 189.366 103.9 189.682C103.664 189.999 103.33 190.239 102.895 190.402C102.461 190.565 101.945 190.646 101.348 190.646C100.842 190.646 100.403 190.605 100.032 190.524C99.67 190.442 99.3488 190.329 99.0683 190.185V189.099C99.3578 189.244 99.7062 189.379 100.113 189.506C100.529 189.624 100.95 189.682 101.375 189.682C101.982 189.682 102.42 189.587 102.692 189.397C102.963 189.198 103.099 188.936 103.099 188.61C103.099 188.429 103.049 188.266 102.95 188.122C102.85 187.977 102.669 187.832 102.407 187.687C102.154 187.543 101.787 187.38 101.308 187.199C100.837 187.018 100.434 186.837 100.1 186.656C99.765 186.475 99.5071 186.258 99.3262 186.005C99.1452 185.751 99.0547 185.425 99.0547 185.027C99.0547 184.412 99.3035 183.937 99.8012 183.602C100.308 183.268 100.968 183.1 101.783 183.1C102.226 183.1 102.638 183.145 103.018 183.236C103.407 183.317 103.769 183.435 104.103 183.589L103.696 184.539C103.497 184.448 103.284 184.371 103.058 184.308C102.841 184.236 102.619 184.181 102.393 184.145C102.167 184.1 101.936 184.077 101.701 184.077C101.213 184.077 100.837 184.159 100.575 184.322C100.321 184.475 100.195 184.688 100.195 184.96C100.195 185.159 100.254 185.33 100.371 185.475C100.489 185.611 100.683 185.747 100.955 185.882C101.235 186.009 101.606 186.163 102.068 186.344C102.529 186.516 102.923 186.692 103.248 186.873C103.574 187.054 103.823 187.276 103.995 187.538C104.167 187.791 104.253 188.113 104.253 188.502ZM108.82 183.1C109.444 183.1 109.978 183.236 110.421 183.507C110.873 183.779 111.217 184.163 111.452 184.661C111.697 185.15 111.819 185.724 111.819 186.385V187.104H106.838C106.856 187.927 107.064 188.556 107.462 188.99C107.87 189.415 108.435 189.628 109.159 189.628C109.62 189.628 110.027 189.587 110.38 189.506C110.742 189.415 111.113 189.289 111.493 189.126V190.171C111.122 190.334 110.756 190.451 110.394 190.524C110.032 190.605 109.602 190.646 109.105 190.646C108.417 190.646 107.806 190.506 107.272 190.225C106.748 189.945 106.336 189.529 106.037 188.977C105.748 188.416 105.603 187.733 105.603 186.927C105.603 186.131 105.734 185.448 105.997 184.878C106.268 184.308 106.644 183.869 107.123 183.562C107.612 183.254 108.177 183.1 108.82 183.1ZM108.806 184.077C108.236 184.077 107.784 184.263 107.449 184.634C107.123 184.996 106.929 185.502 106.865 186.154H110.57C110.57 185.738 110.507 185.376 110.38 185.068C110.254 184.76 110.059 184.521 109.797 184.349C109.543 184.168 109.213 184.077 108.806 184.077ZM118.407 188.502C118.407 188.972 118.29 189.366 118.054 189.682C117.819 189.999 117.484 190.239 117.05 190.402C116.616 190.565 116.1 190.646 115.503 190.646C114.996 190.646 114.557 190.605 114.186 190.524C113.825 190.442 113.503 190.329 113.223 190.185V189.099C113.512 189.244 113.861 189.379 114.268 189.506C114.684 189.624 115.105 189.682 115.53 189.682C116.136 189.682 116.575 189.587 116.846 189.397C117.118 189.198 117.254 188.936 117.254 188.61C117.254 188.429 117.204 188.266 117.104 188.122C117.005 187.977 116.824 187.832 116.561 187.687C116.308 187.543 115.942 187.38 115.462 187.199C114.992 187.018 114.589 186.837 114.254 186.656C113.92 186.475 113.662 186.258 113.481 186.005C113.3 185.751 113.209 185.425 113.209 185.027C113.209 184.412 113.458 183.937 113.956 183.602C114.462 183.268 115.123 183.1 115.937 183.1C116.38 183.1 116.792 183.145 117.172 183.236C117.561 183.317 117.923 183.435 118.258 183.589L117.851 184.539C117.652 184.448 117.439 184.371 117.213 184.308C116.996 184.236 116.774 184.181 116.548 184.145C116.322 184.1 116.091 184.077 115.856 184.077C115.367 184.077 114.992 184.159 114.729 184.322C114.476 184.475 114.349 184.688 114.349 184.96C114.349 185.159 114.408 185.33 114.526 185.475C114.643 185.611 114.838 185.747 115.109 185.882C115.39 186.009 115.761 186.163 116.222 186.344C116.684 186.516 117.077 186.692 117.403 186.873C117.729 187.054 117.977 187.276 118.149 187.538C118.321 187.791 118.407 188.113 118.407 188.502Z" fill="#666666" />
                      <path d="M123.378 190.026H318.622" stroke="#E3E3E3" stroke-width="0.969388" stroke-linecap="square" stroke-dasharray="0 3.88" />
                      <path d="M326.699 184.566C327.36 184.566 327.934 184.679 328.423 184.905C328.911 185.131 329.287 185.457 329.549 185.882C329.821 186.299 329.956 186.81 329.956 187.416C329.956 188.085 329.812 188.665 329.522 189.153C329.233 189.633 328.816 190.004 328.274 190.266C327.74 190.519 327.093 190.646 326.333 190.646C325.835 190.646 325.365 190.601 324.921 190.51C324.487 190.42 324.121 190.289 323.822 190.117V188.99C324.148 189.189 324.541 189.348 325.003 189.465C325.473 189.574 325.921 189.628 326.346 189.628C326.826 189.628 327.242 189.556 327.595 189.411C327.957 189.257 328.237 189.026 328.436 188.719C328.635 188.402 328.735 188.009 328.735 187.538C328.735 186.905 328.54 186.421 328.151 186.086C327.762 185.742 327.147 185.57 326.306 185.57C326.052 185.57 325.763 185.593 325.437 185.638C325.111 185.683 324.849 185.729 324.65 185.774L324.053 185.394L324.419 180.82H329.278V181.906H325.437L325.206 184.715C325.36 184.688 325.568 184.656 325.831 184.62C326.093 184.584 326.383 184.566 326.699 184.566ZM337.831 185.652C337.831 186.439 337.773 187.14 337.655 187.755C337.537 188.37 337.347 188.895 337.085 189.33C336.832 189.755 336.497 190.08 336.081 190.307C335.674 190.533 335.18 190.646 334.601 190.646C333.878 190.646 333.276 190.447 332.796 190.049C332.326 189.651 331.973 189.081 331.738 188.339C331.512 187.588 331.399 186.692 331.399 185.652C331.399 184.602 331.503 183.706 331.711 182.965C331.928 182.223 332.272 181.657 332.742 181.268C333.213 180.87 333.832 180.671 334.601 180.671C335.325 180.671 335.927 180.87 336.406 181.268C336.886 181.657 337.243 182.223 337.479 182.965C337.714 183.706 337.831 184.602 337.831 185.652ZM332.593 185.652C332.593 186.538 332.656 187.276 332.783 187.864C332.919 188.452 333.131 188.895 333.421 189.194C333.719 189.483 334.113 189.628 334.601 189.628C335.09 189.628 335.479 189.483 335.769 189.194C336.067 188.904 336.284 188.465 336.42 187.877C336.556 187.28 336.624 186.538 336.624 185.652C336.624 184.765 336.556 184.032 336.42 183.453C336.284 182.865 336.067 182.426 335.769 182.137C335.479 181.838 335.09 181.689 334.601 181.689C334.113 181.689 333.719 181.838 333.421 182.137C333.131 182.426 332.919 182.865 332.783 183.453C332.656 184.032 332.593 184.765 332.593 185.652Z" fill="#181818" />
                      <path d="M57.8836 225.393H56.6621V216.775H53.6357V215.703H60.8964V216.775H57.8836V225.393ZM64.9117 217.983C65.0474 217.983 65.1921 217.992 65.3459 218.01C65.5088 218.019 65.649 218.037 65.7667 218.064L65.6174 219.164C65.4998 219.136 65.3686 219.114 65.2238 219.096C65.0881 219.078 64.9569 219.069 64.8302 219.069C64.5498 219.069 64.2829 219.127 64.0295 219.245C63.7762 219.363 63.55 219.53 63.3509 219.747C63.1519 219.955 62.9936 220.209 62.8759 220.507C62.7674 220.806 62.7131 221.14 62.7131 221.511V225.393H61.5188V218.119H62.4959L62.6317 219.449H62.6859C62.8398 219.177 63.0252 218.933 63.2424 218.716C63.4595 218.489 63.7083 218.313 63.9888 218.186C64.2693 218.051 64.5769 217.983 64.9117 217.983ZM69.6149 217.996C70.5016 217.996 71.1575 218.191 71.5828 218.58C72.008 218.969 72.2206 219.589 72.2206 220.439V225.393H71.352L71.1213 224.361H71.067C70.859 224.624 70.6418 224.845 70.4156 225.026C70.1985 225.198 69.9451 225.325 69.6556 225.406C69.3751 225.488 69.0313 225.529 68.6242 225.529C68.1899 225.529 67.7963 225.452 67.4435 225.298C67.0997 225.144 66.8282 224.909 66.6292 224.592C66.4301 224.266 66.3306 223.859 66.3306 223.371C66.3306 222.647 66.6156 222.09 67.1856 221.701C67.7556 221.303 68.6332 221.086 69.8185 221.05L71.0535 221.009V220.575C71.0535 219.969 70.9223 219.548 70.6599 219.313C70.3975 219.078 70.0266 218.96 69.547 218.96C69.167 218.96 68.8051 219.019 68.4613 219.136C68.1175 219.245 67.7963 219.372 67.4978 219.516L67.1313 218.621C67.448 218.449 67.8235 218.304 68.2578 218.186C68.692 218.06 69.1444 217.996 69.6149 217.996ZM69.9678 221.878C69.063 221.914 68.4342 222.059 68.0813 222.312C67.7375 222.565 67.5656 222.923 67.5656 223.384C67.5656 223.791 67.6878 224.09 67.932 224.28C68.1854 224.47 68.5066 224.565 68.8956 224.565C69.5109 224.565 70.022 224.398 70.4292 224.063C70.8363 223.719 71.0399 223.194 71.0399 222.489V221.837L69.9678 221.878ZM77.9688 217.983C78.8373 217.983 79.4933 218.195 79.9366 218.621C80.3799 219.037 80.6016 219.715 80.6016 220.656V225.393H79.4209V220.738C79.4209 220.15 79.2897 219.711 79.0273 219.421C78.7649 219.132 78.3533 218.987 77.7923 218.987C76.9871 218.987 76.4307 219.213 76.123 219.666C75.8154 220.118 75.6616 220.769 75.6616 221.62V225.393H74.4673V218.119H75.4309L75.6073 219.109H75.6752C75.838 218.856 76.0371 218.648 76.2723 218.485C76.5166 218.313 76.7835 218.186 77.073 218.105C77.3626 218.024 77.6611 217.983 77.9688 217.983ZM87.5931 223.384C87.5931 223.855 87.4755 224.248 87.2403 224.565C87.005 224.882 86.6703 225.121 86.236 225.284C85.8017 225.447 85.286 225.529 84.6888 225.529C84.1822 225.529 83.7434 225.488 83.3724 225.406C83.0105 225.325 82.6893 225.212 82.4088 225.067V223.981C82.6984 224.126 83.0467 224.262 83.4538 224.389C83.87 224.506 84.2907 224.565 84.716 224.565C85.3222 224.565 85.761 224.47 86.0324 224.28C86.3038 224.081 86.4396 223.819 86.4396 223.493C86.4396 223.312 86.3898 223.149 86.2903 223.004C86.1907 222.859 86.0098 222.715 85.7474 222.57C85.4941 222.425 85.1277 222.262 84.6481 222.081C84.1777 221.9 83.775 221.719 83.4403 221.539C83.1055 221.358 82.8477 221.14 82.6667 220.887C82.4857 220.634 82.3953 220.308 82.3953 219.91C82.3953 219.295 82.6441 218.82 83.1417 218.485C83.6484 218.15 84.3088 217.983 85.1231 217.983C85.5665 217.983 85.9781 218.028 86.3581 218.119C86.7472 218.2 87.1091 218.318 87.4438 218.471L87.0367 219.421C86.8377 219.331 86.625 219.254 86.3988 219.191C86.1817 219.118 85.96 219.064 85.7338 219.028C85.5077 218.983 85.2769 218.96 85.0417 218.96C84.5531 218.96 84.1777 219.041 83.9153 219.204C83.6619 219.358 83.5353 219.571 83.5353 219.842C83.5353 220.041 83.5941 220.213 83.7117 220.358C83.8293 220.494 84.0238 220.629 84.2953 220.765C84.5757 220.892 84.9467 221.045 85.4081 221.226C85.8696 221.398 86.2631 221.575 86.5888 221.756C86.9146 221.937 87.1634 222.158 87.3353 222.421C87.5072 222.674 87.5931 222.995 87.5931 223.384ZM92.1058 217.996C92.9925 217.996 93.6485 218.191 94.0737 218.58C94.4989 218.969 94.7116 219.589 94.7116 220.439V225.393H93.843L93.6123 224.361H93.558C93.3499 224.624 93.1327 224.845 92.9066 225.026C92.6894 225.198 92.4361 225.325 92.1466 225.406C91.8661 225.488 91.5223 225.529 91.1151 225.529C90.6808 225.529 90.2873 225.452 89.9344 225.298C89.5906 225.144 89.3192 224.909 89.1201 224.592C88.9211 224.266 88.8216 223.859 88.8216 223.371C88.8216 222.647 89.1066 222.09 89.6766 221.701C90.2466 221.303 91.1242 221.086 92.3094 221.05L93.5444 221.009V220.575C93.5444 219.969 93.4132 219.548 93.1508 219.313C92.8885 219.078 92.5175 218.96 92.038 218.96C91.658 218.96 91.2961 219.019 90.9523 219.136C90.6085 219.245 90.2873 219.372 89.9887 219.516L89.6223 218.621C89.9389 218.449 90.3144 218.304 90.7487 218.186C91.183 218.06 91.6354 217.996 92.1058 217.996ZM92.4587 221.878C91.5539 221.914 90.9251 222.059 90.5723 222.312C90.2285 222.565 90.0566 222.923 90.0566 223.384C90.0566 223.791 90.1787 224.09 90.423 224.28C90.6763 224.47 90.9975 224.565 91.3866 224.565C92.0018 224.565 92.513 224.398 92.9201 224.063C93.3273 223.719 93.5308 223.194 93.5308 222.489V221.837L92.4587 221.878ZM99.8761 225.529C99.2337 225.529 98.6592 225.397 98.1525 225.135C97.6549 224.873 97.2614 224.465 96.9718 223.914C96.6914 223.362 96.5511 222.656 96.5511 221.796C96.5511 220.901 96.7004 220.172 96.999 219.611C97.2975 219.05 97.7002 218.639 98.2068 218.376C98.7225 218.114 99.3061 217.983 99.9575 217.983C100.329 217.983 100.686 218.024 101.03 218.105C101.374 218.177 101.654 218.268 101.871 218.376L101.505 219.367C101.288 219.286 101.034 219.209 100.745 219.136C100.455 219.064 100.184 219.028 99.9304 219.028C99.4418 219.028 99.0392 219.132 98.7225 219.34C98.4059 219.548 98.1706 219.856 98.0168 220.263C97.863 220.67 97.7861 221.177 97.7861 221.783C97.7861 222.362 97.863 222.855 98.0168 223.262C98.1706 223.669 98.4014 223.977 98.709 224.185C99.0166 224.393 99.4011 224.497 99.8625 224.497C100.261 224.497 100.609 224.456 100.908 224.375C101.215 224.294 101.496 224.194 101.749 224.076V225.135C101.505 225.262 101.233 225.357 100.935 225.42C100.645 225.492 100.292 225.529 99.8761 225.529ZM105.908 224.551C106.089 224.551 106.275 224.538 106.465 224.511C106.655 224.474 106.808 224.438 106.926 224.402V225.311C106.799 225.375 106.618 225.424 106.383 225.461C106.148 225.506 105.922 225.529 105.705 225.529C105.325 225.529 104.972 225.465 104.646 225.339C104.329 225.203 104.072 224.972 103.872 224.646C103.673 224.321 103.574 223.864 103.574 223.276V219.041H102.542V218.471L103.587 217.996L104.062 216.449H104.768V218.119H106.872V219.041H104.768V223.249C104.768 223.692 104.872 224.022 105.08 224.239C105.297 224.447 105.573 224.551 105.908 224.551ZM109.577 218.119V225.393H108.383V218.119H109.577ZM108.993 215.391C109.174 215.391 109.333 215.454 109.468 215.581C109.613 215.698 109.686 215.888 109.686 216.151C109.686 216.404 109.613 216.594 109.468 216.721C109.333 216.847 109.174 216.911 108.993 216.911C108.794 216.911 108.627 216.847 108.491 216.721C108.356 216.594 108.288 216.404 108.288 216.151C108.288 215.888 108.356 215.698 108.491 215.581C108.627 215.454 108.794 215.391 108.993 215.391ZM118.206 221.742C118.206 222.348 118.124 222.887 117.962 223.357C117.808 223.819 117.582 224.212 117.283 224.538C116.993 224.864 116.636 225.112 116.211 225.284C115.795 225.447 115.329 225.529 114.813 225.529C114.333 225.529 113.89 225.447 113.483 225.284C113.076 225.112 112.723 224.864 112.424 224.538C112.126 224.212 111.891 223.819 111.719 223.357C111.556 222.887 111.474 222.348 111.474 221.742C111.474 220.937 111.61 220.258 111.882 219.706C112.153 219.145 112.542 218.72 113.049 218.431C113.555 218.132 114.157 217.983 114.854 217.983C115.514 217.983 116.093 218.132 116.591 218.431C117.097 218.72 117.491 219.145 117.772 219.706C118.061 220.258 118.206 220.937 118.206 221.742ZM112.709 221.742C112.709 222.312 112.782 222.81 112.927 223.235C113.08 223.651 113.316 223.972 113.632 224.199C113.949 224.425 114.352 224.538 114.84 224.538C115.329 224.538 115.731 224.425 116.048 224.199C116.365 223.972 116.595 223.651 116.74 223.235C116.894 222.81 116.971 222.312 116.971 221.742C116.971 221.163 116.894 220.67 116.74 220.263C116.586 219.856 116.351 219.544 116.034 219.326C115.727 219.1 115.324 218.987 114.827 218.987C114.085 218.987 113.546 219.231 113.212 219.72C112.877 220.209 112.709 220.883 112.709 221.742ZM123.6 217.983C124.469 217.983 125.125 218.195 125.568 218.621C126.011 219.037 126.233 219.715 126.233 220.656V225.393H125.052V220.738C125.052 220.15 124.921 219.711 124.659 219.421C124.396 219.132 123.985 218.987 123.424 218.987C122.618 218.987 122.062 219.213 121.754 219.666C121.447 220.118 121.293 220.769 121.293 221.62V225.393H120.099V218.119H121.062L121.239 219.109H121.306C121.469 218.856 121.668 218.648 121.904 218.485C122.148 218.313 122.415 218.186 122.704 218.105C122.994 218.024 123.292 217.983 123.6 217.983ZM133.224 223.384C133.224 223.855 133.107 224.248 132.872 224.565C132.636 224.882 132.302 225.121 131.867 225.284C131.433 225.447 130.917 225.529 130.32 225.529C129.813 225.529 129.375 225.488 129.004 225.406C128.642 225.325 128.321 225.212 128.04 225.067V223.981C128.33 224.126 128.678 224.262 129.085 224.389C129.501 224.506 129.922 224.565 130.347 224.565C130.953 224.565 131.392 224.47 131.664 224.28C131.935 224.081 132.071 223.819 132.071 223.493C132.071 223.312 132.021 223.149 131.922 223.004C131.822 222.859 131.641 222.715 131.379 222.57C131.125 222.425 130.759 222.262 130.279 222.081C129.809 221.9 129.406 221.719 129.072 221.539C128.737 221.358 128.479 221.14 128.298 220.887C128.117 220.634 128.027 220.308 128.027 219.91C128.027 219.295 128.275 218.82 128.773 218.485C129.28 218.15 129.94 217.983 130.754 217.983C131.198 217.983 131.609 218.028 131.989 218.119C132.378 218.2 132.74 218.318 133.075 218.471L132.668 219.421C132.469 219.331 132.256 219.254 132.03 219.191C131.813 219.118 131.591 219.064 131.365 219.028C131.139 218.983 130.908 218.96 130.673 218.96C130.184 218.96 129.809 219.041 129.547 219.204C129.293 219.358 129.167 219.571 129.167 219.842C129.167 220.041 129.225 220.213 129.343 220.358C129.461 220.494 129.655 220.629 129.927 220.765C130.207 220.892 130.578 221.045 131.039 221.226C131.501 221.398 131.894 221.575 132.22 221.756C132.546 221.937 132.795 222.158 132.967 222.421C133.138 222.674 133.224 222.995 133.224 223.384Z" fill="#666666" />
                      <path d="M138.378 224.908H326.622" stroke="#E3E3E3" stroke-width="0.969388" stroke-linecap="square" stroke-dasharray="0 3.88" />
                      <path d="M335.551 225.393H334.384V218.621C334.384 218.358 334.384 218.137 334.384 217.956C334.393 217.775 334.402 217.607 334.411 217.454C334.42 217.291 334.429 217.123 334.439 216.951C334.294 217.096 334.163 217.218 334.045 217.318C333.927 217.417 333.778 217.544 333.597 217.698L332.566 218.539L331.941 217.739L334.561 215.703H335.551V225.393Z" fill="#181818" />
                      <path d="M61.6429 250.586L58.1821 260.276H56.9607L53.5 250.586H54.7757L56.9607 256.801C57.0602 257.064 57.1462 257.317 57.2186 257.561C57.291 257.806 57.3543 258.041 57.4086 258.267C57.4719 258.484 57.5262 258.701 57.5714 258.918C57.6167 258.701 57.6664 258.48 57.7207 258.253C57.784 258.027 57.8519 257.792 57.9243 257.548C58.0057 257.303 58.0917 257.046 58.1821 256.774L60.3536 250.586H61.6429ZM63.9854 253.001V260.276H62.7911V253.001H63.9854ZM63.4018 250.273C63.5828 250.273 63.7411 250.337 63.8768 250.463C64.0216 250.581 64.094 250.771 64.094 251.033C64.094 251.287 64.0216 251.477 63.8768 251.603C63.7411 251.73 63.5828 251.793 63.4018 251.793C63.2028 251.793 63.0354 251.73 62.8997 251.603C62.764 251.477 62.6961 251.287 62.6961 251.033C62.6961 250.771 62.764 250.581 62.8997 250.463C63.0354 250.337 63.2028 250.273 63.4018 250.273ZM71.0264 258.267C71.0264 258.737 70.9088 259.131 70.6736 259.448C70.4383 259.764 70.1036 260.004 69.6693 260.167C69.235 260.33 68.7193 260.411 68.1222 260.411C67.6155 260.411 67.1767 260.371 66.8057 260.289C66.4438 260.208 66.1226 260.095 65.8422 259.95V258.864C66.1317 259.009 66.48 259.145 66.8872 259.271C67.3033 259.389 67.7241 259.448 68.1493 259.448C68.7555 259.448 69.1943 259.353 69.4657 259.163C69.7372 258.964 69.8729 258.701 69.8729 258.376C69.8729 258.195 69.8231 258.032 69.7236 257.887C69.6241 257.742 69.4431 257.597 69.1807 257.453C68.9274 257.308 68.561 257.145 68.0814 256.964C67.611 256.783 67.2083 256.602 66.8736 256.421C66.5388 256.24 66.281 256.023 66.1 255.77C65.9191 255.516 65.8286 255.191 65.8286 254.793C65.8286 254.177 66.0774 253.702 66.575 253.368C67.0817 253.033 67.7422 252.866 68.5564 252.866C68.9998 252.866 69.4114 252.911 69.7914 253.001C70.1805 253.083 70.5424 253.2 70.8772 253.354L70.47 254.304C70.271 254.214 70.0583 254.137 69.8322 254.073C69.615 254.001 69.3933 253.947 69.1672 253.911C68.941 253.865 68.7103 253.843 68.475 253.843C67.9864 253.843 67.611 253.924 67.3486 254.087C67.0952 254.241 66.9686 254.453 66.9686 254.725C66.9686 254.924 67.0274 255.096 67.145 255.241C67.2626 255.376 67.4572 255.512 67.7286 255.648C68.0091 255.774 68.38 255.928 68.8414 256.109C69.3029 256.281 69.6964 256.457 70.0222 256.638C70.3479 256.819 70.5967 257.041 70.7686 257.303C70.9405 257.557 71.0264 257.878 71.0264 258.267ZM78.8642 253.001V260.276H77.887L77.7106 259.312H77.6563C77.5025 259.565 77.3034 259.773 77.0592 259.936C76.8149 260.099 76.548 260.217 76.2584 260.289C75.9689 260.371 75.6658 260.411 75.3492 260.411C74.7701 260.411 74.2815 260.321 73.8834 260.14C73.4944 259.95 73.2003 259.66 73.0013 259.271C72.8022 258.882 72.7027 258.38 72.7027 257.765V253.001H73.9106V257.683C73.9106 258.262 74.0418 258.697 74.3042 258.986C74.5665 259.276 74.9737 259.421 75.5256 259.421C76.0684 259.421 76.4937 259.321 76.8013 259.122C77.118 258.914 77.3396 258.615 77.4663 258.226C77.602 257.828 77.6699 257.349 77.6699 256.788V253.001H78.8642ZM83.9285 252.879C84.8152 252.879 85.4711 253.074 85.8964 253.463C86.3216 253.852 86.5342 254.471 86.5342 255.322V260.276H85.6657L85.435 259.244H85.3807C85.1726 259.506 84.9554 259.728 84.7292 259.909C84.5121 260.081 84.2588 260.208 83.9692 260.289C83.6888 260.371 83.345 260.411 82.9378 260.411C82.5035 260.411 82.11 260.334 81.7571 260.181C81.4133 260.027 81.1419 259.791 80.9428 259.475C80.7438 259.149 80.6442 258.742 80.6442 258.253C80.6442 257.53 80.9292 256.973 81.4992 256.584C82.0692 256.186 82.9469 255.969 84.1321 255.933L85.3671 255.892V255.458C85.3671 254.851 85.2359 254.431 84.9735 254.196C84.7111 253.96 84.3402 253.843 83.8607 253.843C83.4807 253.843 83.1188 253.901 82.775 254.019C82.4311 254.128 82.11 254.254 81.8114 254.399L81.445 253.503C81.7616 253.331 82.1371 253.187 82.5714 253.069C83.0057 252.942 83.458 252.879 83.9285 252.879ZM84.2814 256.761C83.3766 256.797 82.7478 256.941 82.395 257.195C82.0511 257.448 81.8792 257.806 81.8792 258.267C81.8792 258.674 82.0014 258.973 82.2457 259.163C82.499 259.353 82.8202 259.448 83.2092 259.448C83.8245 259.448 84.3357 259.28 84.7428 258.946C85.15 258.602 85.3535 258.077 85.3535 257.371V256.72L84.2814 256.761ZM89.9752 260.276H88.7809V249.961H89.9752V260.276ZM93.4741 253.001V260.276H92.2798V253.001H93.4741ZM92.8905 250.273C93.0715 250.273 93.2298 250.337 93.3655 250.463C93.5103 250.581 93.5827 250.771 93.5827 251.033C93.5827 251.287 93.5103 251.477 93.3655 251.603C93.2298 251.73 93.0715 251.793 92.8905 251.793C92.6915 251.793 92.5241 251.73 92.3884 251.603C92.2527 251.477 92.1848 251.287 92.1848 251.033C92.1848 250.771 92.2527 250.581 92.3884 250.463C92.5241 250.337 92.6915 250.273 92.8905 250.273ZM100.474 260.276H95.1544V259.488L99.063 253.924H95.3851V253.001H100.379V253.897L96.5251 259.353H100.474V260.276ZM104.909 252.879C105.795 252.879 106.451 253.074 106.876 253.463C107.302 253.852 107.514 254.471 107.514 255.322V260.276H106.646L106.415 259.244H106.361C106.153 259.506 105.935 259.728 105.709 259.909C105.492 260.081 105.239 260.208 104.949 260.289C104.669 260.371 104.325 260.411 103.918 260.411C103.484 260.411 103.09 260.334 102.737 260.181C102.393 260.027 102.122 259.791 101.923 259.475C101.724 259.149 101.624 258.742 101.624 258.253C101.624 257.53 101.909 256.973 102.479 256.584C103.049 256.186 103.927 255.969 105.112 255.933L106.347 255.892V255.458C106.347 254.851 106.216 254.431 105.954 254.196C105.691 253.96 105.32 253.843 104.841 253.843C104.461 253.843 104.099 253.901 103.755 254.019C103.411 254.128 103.09 254.254 102.791 254.399L102.425 253.503C102.742 253.331 103.117 253.187 103.551 253.069C103.986 252.942 104.438 252.879 104.909 252.879ZM105.261 256.761C104.357 256.797 103.728 256.941 103.375 257.195C103.031 257.448 102.859 257.806 102.859 258.267C102.859 258.674 102.981 258.973 103.226 259.163C103.479 259.353 103.8 259.448 104.189 259.448C104.805 259.448 105.316 259.28 105.723 258.946C106.13 258.602 106.334 258.077 106.334 257.371V256.72L105.261 256.761ZM112.19 259.434C112.371 259.434 112.557 259.421 112.747 259.393C112.937 259.357 113.091 259.321 113.208 259.285V260.194C113.081 260.257 112.901 260.307 112.665 260.343C112.43 260.389 112.204 260.411 111.987 260.411C111.607 260.411 111.254 260.348 110.928 260.221C110.611 260.086 110.354 259.855 110.155 259.529C109.956 259.203 109.856 258.746 109.856 258.158V253.924H108.825V253.354L109.87 252.879L110.345 251.332H111.05V253.001H113.154V253.924H111.05V258.131C111.05 258.575 111.154 258.905 111.362 259.122C111.58 259.33 111.856 259.434 112.19 259.434ZM115.859 253.001V260.276H114.665V253.001H115.859ZM115.275 250.273C115.456 250.273 115.615 250.337 115.75 250.463C115.895 250.581 115.968 250.771 115.968 251.033C115.968 251.287 115.895 251.477 115.75 251.603C115.615 251.73 115.456 251.793 115.275 251.793C115.076 251.793 114.909 251.73 114.773 251.603C114.638 251.477 114.57 251.287 114.57 251.033C114.57 250.771 114.638 250.581 114.773 250.463C114.909 250.337 115.076 250.273 115.275 250.273ZM124.488 256.625C124.488 257.231 124.406 257.769 124.244 258.24C124.09 258.701 123.864 259.095 123.565 259.421C123.276 259.746 122.918 259.995 122.493 260.167C122.077 260.33 121.611 260.411 121.095 260.411C120.616 260.411 120.172 260.33 119.765 260.167C119.358 259.995 119.005 259.746 118.706 259.421C118.408 259.095 118.173 258.701 118.001 258.24C117.838 257.769 117.756 257.231 117.756 256.625C117.756 255.82 117.892 255.141 118.164 254.589C118.435 254.028 118.824 253.603 119.331 253.313C119.837 253.015 120.439 252.866 121.136 252.866C121.796 252.866 122.375 253.015 122.873 253.313C123.38 253.603 123.773 254.028 124.054 254.589C124.343 255.141 124.488 255.82 124.488 256.625ZM118.991 256.625C118.991 257.195 119.064 257.692 119.209 258.118C119.362 258.534 119.598 258.855 119.914 259.081C120.231 259.307 120.634 259.421 121.122 259.421C121.611 259.421 122.013 259.307 122.33 259.081C122.647 258.855 122.877 258.534 123.022 258.118C123.176 257.692 123.253 257.195 123.253 256.625C123.253 256.046 123.176 255.553 123.022 255.146C122.868 254.738 122.633 254.426 122.316 254.209C122.009 253.983 121.606 253.87 121.109 253.87C120.367 253.87 119.828 254.114 119.494 254.603C119.159 255.091 118.991 255.765 118.991 256.625ZM129.882 252.866C130.751 252.866 131.407 253.078 131.85 253.503C132.293 253.92 132.515 254.598 132.515 255.539V260.276H131.334V255.621C131.334 255.032 131.203 254.594 130.941 254.304C130.678 254.015 130.267 253.87 129.706 253.87C128.9 253.87 128.344 254.096 128.036 254.548C127.729 255.001 127.575 255.652 127.575 256.503V260.276H126.381V253.001H127.344L127.521 253.992H127.589C127.751 253.739 127.95 253.531 128.186 253.368C128.43 253.196 128.697 253.069 128.986 252.988C129.276 252.906 129.575 252.866 129.882 252.866ZM139.506 258.267C139.506 258.737 139.389 259.131 139.154 259.448C138.918 259.764 138.584 260.004 138.149 260.167C137.715 260.33 137.199 260.411 136.602 260.411C136.096 260.411 135.657 260.371 135.286 260.289C134.924 260.208 134.603 260.095 134.322 259.95V258.864C134.612 259.009 134.96 259.145 135.367 259.271C135.783 259.389 136.204 259.448 136.629 259.448C137.236 259.448 137.674 259.353 137.946 259.163C138.217 258.964 138.353 258.701 138.353 258.376C138.353 258.195 138.303 258.032 138.204 257.887C138.104 257.742 137.923 257.597 137.661 257.453C137.407 257.308 137.041 257.145 136.561 256.964C136.091 256.783 135.688 256.602 135.354 256.421C135.019 256.24 134.761 256.023 134.58 255.77C134.399 255.516 134.309 255.191 134.309 254.793C134.309 254.177 134.557 253.702 135.055 253.368C135.562 253.033 136.222 252.866 137.036 252.866C137.48 252.866 137.891 252.911 138.271 253.001C138.661 253.083 139.022 253.2 139.357 253.354L138.95 254.304C138.751 254.214 138.538 254.137 138.312 254.073C138.095 254.001 137.873 253.947 137.647 253.911C137.421 253.865 137.19 253.843 136.955 253.843C136.466 253.843 136.091 253.924 135.829 254.087C135.575 254.241 135.449 254.453 135.449 254.725C135.449 254.924 135.507 255.096 135.625 255.241C135.743 255.376 135.937 255.512 136.209 255.648C136.489 255.774 136.86 255.928 137.321 256.109C137.783 256.281 138.176 256.457 138.502 256.638C138.828 256.819 139.077 257.041 139.249 257.303C139.421 257.557 139.506 257.878 139.506 258.267Z" fill="#666666" />
                      <path d="M144.378 259.791H326.622" stroke="#E3E3E3" stroke-width="0.969388" stroke-linecap="square" stroke-dasharray="0 3.88" />
                      <path d="M337.791 260.276H331.385V259.285L333.923 256.72C334.411 256.231 334.823 255.797 335.158 255.417C335.493 255.037 335.746 254.666 335.918 254.304C336.09 253.933 336.176 253.531 336.176 253.096C336.176 252.562 336.017 252.16 335.701 251.888C335.384 251.608 334.972 251.468 334.466 251.468C333.995 251.468 333.579 251.549 333.217 251.712C332.864 251.875 332.502 252.101 332.131 252.391L331.494 251.59C331.747 251.373 332.023 251.178 332.321 251.006C332.629 250.834 332.959 250.699 333.312 250.599C333.674 250.5 334.059 250.45 334.466 250.45C335.072 250.45 335.592 250.554 336.026 250.762C336.461 250.97 336.795 251.269 337.031 251.658C337.275 252.038 337.397 252.495 337.397 253.028C337.397 253.408 337.338 253.77 337.221 254.114C337.103 254.449 336.936 254.779 336.719 255.105C336.501 255.431 336.239 255.761 335.931 256.096C335.624 256.43 335.284 256.779 334.914 257.141L332.891 259.136V259.19H337.791V260.276Z" fill="#181818" />
                      <path d="M57.8836 295.158H56.6621V286.54H53.6357V285.468H60.8964V286.54H57.8836V295.158ZM64.9117 287.748C65.0474 287.748 65.1921 287.757 65.3459 287.775C65.5088 287.784 65.649 287.802 65.7667 287.83L65.6174 288.929C65.4998 288.902 65.3686 288.879 65.2238 288.861C65.0881 288.843 64.9569 288.834 64.8302 288.834C64.5498 288.834 64.2829 288.893 64.0295 289.01C63.7762 289.128 63.55 289.295 63.3509 289.512C63.1519 289.721 62.9936 289.974 62.8759 290.272C62.7674 290.571 62.7131 290.906 62.7131 291.277V295.158H61.5188V287.884H62.4959L62.6317 289.214H62.6859C62.8398 288.942 63.0252 288.698 63.2424 288.481C63.4595 288.255 63.7083 288.078 63.9888 287.952C64.2693 287.816 64.5769 287.748 64.9117 287.748ZM69.6149 287.762C70.5016 287.762 71.1575 287.956 71.5828 288.345C72.008 288.734 72.2206 289.354 72.2206 290.205V295.158H71.352L71.1213 294.127H71.067C70.859 294.389 70.6418 294.611 70.4156 294.792C70.1985 294.964 69.9451 295.09 69.6556 295.172C69.3751 295.253 69.0313 295.294 68.6242 295.294C68.1899 295.294 67.7963 295.217 67.4435 295.063C67.0997 294.909 66.8282 294.674 66.6292 294.357C66.4301 294.032 66.3306 293.625 66.3306 293.136C66.3306 292.412 66.6156 291.856 67.1856 291.467C67.7556 291.069 68.6332 290.852 69.8185 290.815L71.0535 290.775V290.34C71.0535 289.734 70.9223 289.313 70.6599 289.078C70.3975 288.843 70.0266 288.725 69.547 288.725C69.167 288.725 68.8051 288.784 68.4613 288.902C68.1175 289.01 67.7963 289.137 67.4978 289.282L67.1313 288.386C67.448 288.214 67.8235 288.069 68.2578 287.952C68.692 287.825 69.1444 287.762 69.6149 287.762ZM69.9678 291.643C69.063 291.679 68.4342 291.824 68.0813 292.077C67.7375 292.331 67.5656 292.688 67.5656 293.15C67.5656 293.557 67.6878 293.855 67.932 294.045C68.1854 294.235 68.5066 294.33 68.8956 294.33C69.5109 294.33 70.022 294.163 70.4292 293.828C70.8363 293.484 71.0399 292.96 71.0399 292.254V291.602L69.9678 291.643ZM77.3852 295.294C76.7428 295.294 76.1683 295.163 75.6616 294.9C75.164 294.638 74.7704 294.231 74.4809 293.679C74.2004 293.127 74.0602 292.421 74.0602 291.562C74.0602 290.666 74.2095 289.938 74.508 289.377C74.8066 288.816 75.2092 288.404 75.7159 288.142C76.2316 287.879 76.8152 287.748 77.4666 287.748C77.8376 287.748 78.1949 287.789 78.5388 287.87C78.8826 287.943 79.163 288.033 79.3802 288.142L79.0138 289.132C78.7966 289.051 78.5433 288.974 78.2538 288.902C77.9642 288.829 77.6928 288.793 77.4395 288.793C76.9509 288.793 76.5483 288.897 76.2316 289.105C75.9149 289.313 75.6797 289.621 75.5259 290.028C75.3721 290.435 75.2952 290.942 75.2952 291.548C75.2952 292.127 75.3721 292.62 75.5259 293.027C75.6797 293.435 75.9104 293.742 76.218 293.95C76.5257 294.158 76.9102 294.262 77.3716 294.262C77.7697 294.262 78.118 294.222 78.4166 294.14C78.7242 294.059 79.0047 293.959 79.258 293.842V294.9C79.0138 295.027 78.7423 295.122 78.4438 295.185C78.1542 295.258 77.8014 295.294 77.3852 295.294ZM82.1687 290.232C82.1687 290.377 82.1596 290.567 82.1415 290.802C82.1325 291.037 82.1235 291.241 82.1144 291.412H82.1687C82.223 291.34 82.3044 291.236 82.413 291.1C82.5215 290.965 82.6301 290.829 82.7387 290.693C82.8563 290.548 82.9558 290.431 83.0373 290.34L85.358 287.884H86.7558L83.8108 290.992L86.9594 295.158H85.5208L82.9965 291.765L82.1687 292.485V295.158H80.988V284.844H82.1687V290.232ZM89.4318 287.884V295.158H88.2376V287.884H89.4318ZM88.8483 285.156C89.0292 285.156 89.1876 285.219 89.3233 285.346C89.468 285.464 89.5404 285.654 89.5404 285.916C89.5404 286.169 89.468 286.359 89.3233 286.486C89.1876 286.613 89.0292 286.676 88.8483 286.676C88.6492 286.676 88.4818 286.613 88.3461 286.486C88.2104 286.359 88.1426 286.169 88.1426 285.916C88.1426 285.654 88.2104 285.464 88.3461 285.346C88.4818 285.219 88.6492 285.156 88.8483 285.156ZM95.2379 287.748C96.1064 287.748 96.7624 287.961 97.2057 288.386C97.6491 288.802 97.8707 289.481 97.8707 290.422V295.158H96.69V290.503C96.69 289.915 96.5588 289.476 96.2964 289.187C96.0341 288.897 95.6224 288.752 95.0614 288.752C94.2562 288.752 93.6998 288.979 93.3922 289.431C93.0845 289.883 92.9307 290.535 92.9307 291.385V295.158H91.7364V287.884H92.7L92.8764 288.875H92.9443C93.1072 288.621 93.3062 288.413 93.5414 288.25C93.7857 288.078 94.0526 287.952 94.3422 287.87C94.6317 287.789 94.9303 287.748 95.2379 287.748ZM102.704 287.748C103.184 287.748 103.614 287.839 103.994 288.02C104.383 288.201 104.713 288.477 104.984 288.847H105.052L105.215 287.884H106.165V295.28C106.165 295.968 106.047 296.542 105.812 297.004C105.577 297.474 105.22 297.827 104.74 298.062C104.261 298.298 103.65 298.415 102.908 298.415C102.383 298.415 101.899 298.375 101.456 298.293C101.022 298.221 100.632 298.108 100.289 297.954V296.855C100.524 296.972 100.782 297.072 101.062 297.153C101.343 297.244 101.646 297.312 101.972 297.357C102.297 297.402 102.632 297.425 102.976 297.425C103.6 297.425 104.089 297.239 104.442 296.868C104.803 296.506 104.984 296.009 104.984 295.375V295.09C104.984 294.982 104.989 294.828 104.998 294.629C105.007 294.421 105.016 294.276 105.025 294.195H104.971C104.717 294.566 104.401 294.842 104.021 295.022C103.65 295.203 103.216 295.294 102.718 295.294C101.777 295.294 101.04 294.964 100.506 294.303C99.9811 293.643 99.7187 292.72 99.7187 291.535C99.7187 290.757 99.8363 290.087 100.072 289.526C100.316 288.956 100.66 288.517 101.103 288.21C101.546 287.902 102.08 287.748 102.704 287.748ZM102.867 288.752C102.46 288.752 102.112 288.861 101.822 289.078C101.542 289.295 101.325 289.612 101.171 290.028C101.026 290.444 100.954 290.951 100.954 291.548C100.954 292.444 101.117 293.132 101.442 293.611C101.777 294.082 102.261 294.317 102.894 294.317C103.265 294.317 103.582 294.272 103.844 294.181C104.107 294.082 104.324 293.932 104.496 293.733C104.668 293.525 104.794 293.263 104.876 292.946C104.957 292.629 104.998 292.254 104.998 291.82V291.535C104.998 290.874 104.921 290.34 104.767 289.933C104.622 289.526 104.392 289.227 104.075 289.037C103.758 288.847 103.356 288.752 102.867 288.752ZM113.212 293.15C113.212 293.62 113.094 294.014 112.859 294.33C112.624 294.647 112.289 294.887 111.855 295.05C111.42 295.212 110.905 295.294 110.308 295.294C109.801 295.294 109.362 295.253 108.991 295.172C108.629 295.09 108.308 294.977 108.028 294.832V293.747C108.317 293.892 108.665 294.027 109.073 294.154C109.489 294.272 109.909 294.33 110.335 294.33C110.941 294.33 111.38 294.235 111.651 294.045C111.923 293.846 112.058 293.584 112.058 293.258C112.058 293.077 112.009 292.914 111.909 292.77C111.809 292.625 111.629 292.48 111.366 292.335C111.113 292.191 110.746 292.028 110.267 291.847C109.796 291.666 109.394 291.485 109.059 291.304C108.724 291.123 108.466 290.906 108.285 290.652C108.104 290.399 108.014 290.073 108.014 289.675C108.014 289.06 108.263 288.585 108.76 288.25C109.267 287.916 109.928 287.748 110.742 287.748C111.185 287.748 111.597 287.793 111.977 287.884C112.366 287.965 112.728 288.083 113.063 288.237L112.655 289.187C112.456 289.096 112.244 289.019 112.018 288.956C111.8 288.884 111.579 288.829 111.353 288.793C111.126 288.748 110.896 288.725 110.66 288.725C110.172 288.725 109.796 288.807 109.534 288.97C109.281 289.123 109.154 289.336 109.154 289.607C109.154 289.807 109.213 289.978 109.33 290.123C109.448 290.259 109.643 290.395 109.914 290.53C110.194 290.657 110.565 290.811 111.027 290.992C111.488 291.164 111.882 291.34 112.208 291.521C112.533 291.702 112.782 291.924 112.954 292.186C113.126 292.439 113.212 292.761 113.212 293.15Z" fill="#666666" />
                      <path d="M118.378 294.674H326.622" stroke="#E3E3E3" stroke-width="0.969388" stroke-linecap="square" stroke-dasharray="0 3.88" />
                      <path d="M335.551 295.158H334.384V288.386C334.384 288.124 334.384 287.902 334.384 287.721C334.393 287.54 334.402 287.373 334.411 287.219C334.42 287.056 334.429 286.889 334.439 286.717C334.294 286.862 334.163 286.984 334.045 287.083C333.927 287.183 333.778 287.309 333.597 287.463L332.566 288.305L331.941 287.504L334.561 285.468H335.551V295.158Z" fill="#181818" />
                      <path d="M60.8964 330.041L59.7293 327.041H55.8886L54.735 330.041H53.5L57.2864 320.31H58.3857L62.1586 330.041H60.8964ZM58.2771 323.024C58.25 322.952 58.2048 322.821 58.1414 322.631C58.0781 322.441 58.0148 322.246 57.9514 322.047C57.8971 321.839 57.8519 321.681 57.8157 321.572C57.7705 321.753 57.7207 321.939 57.6664 322.129C57.6212 322.31 57.5714 322.477 57.5171 322.631C57.4719 322.785 57.4312 322.916 57.395 323.024L56.2957 325.956H59.3629L58.2771 323.024ZM69.7672 320.351L66.3064 330.041H65.085L61.6243 320.351H62.9L65.085 326.566C65.1845 326.829 65.2705 327.082 65.3429 327.326C65.4153 327.571 65.4786 327.806 65.5329 328.032C65.5962 328.249 65.6505 328.466 65.6957 328.684C65.741 328.466 65.7907 328.245 65.845 328.019C65.9084 327.792 65.9762 327.557 66.0486 327.313C66.13 327.069 66.216 326.811 66.3064 326.539L68.4779 320.351H69.7672ZM75.1529 324.924H78.505V329.674C77.9803 329.846 77.451 329.973 76.9172 330.054C76.3834 330.136 75.7772 330.176 75.0986 330.176C74.0943 330.176 73.2484 329.977 72.5608 329.579C71.8731 329.172 71.3484 328.598 70.9865 327.856C70.6336 327.105 70.4572 326.218 70.4572 325.196C70.4572 324.182 70.6562 323.305 71.0543 322.563C71.4524 321.821 72.0224 321.246 72.7643 320.839C73.5153 320.423 74.42 320.215 75.4786 320.215C76.0215 320.215 76.5327 320.265 77.0122 320.364C77.5008 320.464 77.9531 320.604 78.3693 320.785L77.9079 321.844C77.5641 321.69 77.175 321.559 76.7408 321.45C76.3155 321.341 75.8722 321.287 75.4108 321.287C74.6417 321.287 73.9812 321.446 73.4293 321.762C72.8774 322.079 72.4567 322.531 72.1672 323.119C71.8777 323.698 71.7329 324.391 71.7329 325.196C71.7329 325.965 71.855 326.648 72.0993 327.245C72.3527 327.833 72.7462 328.295 73.28 328.629C73.8139 328.955 74.515 329.118 75.3836 329.118C75.6731 329.118 75.9265 329.109 76.1436 329.091C76.3698 329.064 76.5734 329.032 76.7543 328.996C76.9443 328.96 77.1208 328.923 77.2836 328.887V326.01H75.1529V324.924ZM87.0185 320.351C87.8237 320.351 88.4842 320.455 88.9999 320.663C89.5247 320.862 89.9137 321.165 90.167 321.572C90.4204 321.979 90.547 322.491 90.547 323.106C90.547 323.621 90.452 324.051 90.262 324.395C90.072 324.739 89.8277 325.015 89.5292 325.223C89.2397 325.422 88.932 325.58 88.6063 325.698L91.2663 330.041H89.8413L87.4935 326.037H85.5663V330.041H84.3449V320.351H87.0185ZM86.9506 321.409H85.5663V325.006H87.0185C87.5432 325.006 87.973 324.938 88.3077 324.802C88.6425 324.657 88.8868 324.449 89.0406 324.178C89.2035 323.906 89.2849 323.567 89.2849 323.16C89.2849 322.735 89.1989 322.396 89.027 322.142C88.8642 321.889 88.6108 321.703 88.267 321.586C87.9232 321.468 87.4844 321.409 86.9506 321.409ZM93.8187 322.766V330.041H92.6244V322.766H93.8187ZM93.2351 320.039C93.4161 320.039 93.5744 320.102 93.7101 320.229C93.8549 320.346 93.9273 320.536 93.9273 320.799C93.9273 321.052 93.8549 321.242 93.7101 321.369C93.5744 321.495 93.4161 321.559 93.2351 321.559C93.0361 321.559 92.8687 321.495 92.733 321.369C92.5973 321.242 92.5294 321.052 92.5294 320.799C92.5294 320.536 92.5973 320.346 92.733 320.229C92.8687 320.102 93.0361 320.039 93.2351 320.039ZM100.86 328.032C100.86 328.503 100.742 328.896 100.507 329.213C100.272 329.53 99.9369 329.769 99.5026 329.932C99.0683 330.095 98.5526 330.176 97.9554 330.176C97.4488 330.176 97.01 330.136 96.639 330.054C96.2771 329.973 95.9559 329.86 95.6754 329.715V328.629C95.965 328.774 96.3133 328.91 96.7204 329.036C97.1366 329.154 97.5573 329.213 97.9826 329.213C98.5888 329.213 99.0276 329.118 99.299 328.928C99.5704 328.729 99.7062 328.466 99.7062 328.141C99.7062 327.96 99.6564 327.797 99.5569 327.652C99.4573 327.507 99.2764 327.363 99.014 327.218C98.7607 327.073 98.3943 326.91 97.9147 326.729C97.4443 326.548 97.0416 326.367 96.7069 326.186C96.3721 326.006 96.1143 325.788 95.9333 325.535C95.7523 325.282 95.6619 324.956 95.6619 324.558C95.6619 323.943 95.9107 323.468 96.4083 323.133C96.915 322.798 97.5754 322.631 98.3897 322.631C98.8331 322.631 99.2447 322.676 99.6247 322.766C100.014 322.848 100.376 322.966 100.71 323.119L100.303 324.069C100.104 323.979 99.8916 323.902 99.6654 323.839C99.4483 323.766 99.2266 323.712 99.0004 323.676C98.7743 323.631 98.5435 323.608 98.3083 323.608C97.8197 323.608 97.4443 323.689 97.1819 323.852C96.9285 324.006 96.8019 324.219 96.8019 324.49C96.8019 324.689 96.8607 324.861 96.9783 325.006C97.0959 325.141 97.2904 325.277 97.5619 325.413C97.8423 325.54 98.2133 325.693 98.6747 325.874C99.1362 326.046 99.5297 326.223 99.8554 326.404C100.181 326.585 100.43 326.806 100.602 327.069C100.774 327.322 100.86 327.643 100.86 328.032ZM103.798 325.114C103.798 325.259 103.789 325.449 103.771 325.684C103.762 325.92 103.753 326.123 103.744 326.295H103.798C103.852 326.223 103.934 326.119 104.042 325.983C104.151 325.847 104.26 325.711 104.368 325.576C104.486 325.431 104.585 325.313 104.667 325.223L106.987 322.766H108.385L105.44 325.874L108.589 330.041H107.15L104.626 326.648L103.798 327.367V330.041H102.617V319.726H103.798V325.114ZM119.052 327.449C119.052 328.028 118.911 328.521 118.631 328.928C118.351 329.326 117.948 329.634 117.423 329.851C116.907 330.068 116.297 330.176 115.591 330.176C115.229 330.176 114.881 330.158 114.546 330.122C114.22 330.086 113.922 330.036 113.65 329.973C113.379 329.901 113.139 329.815 112.931 329.715V328.548C113.257 328.693 113.659 328.824 114.139 328.941C114.627 329.059 115.13 329.118 115.645 329.118C116.125 329.118 116.527 329.055 116.853 328.928C117.179 328.801 117.423 328.62 117.586 328.385C117.749 328.15 117.83 327.874 117.83 327.557C117.83 327.241 117.762 326.974 117.627 326.756C117.491 326.539 117.256 326.34 116.921 326.159C116.595 325.969 116.138 325.77 115.55 325.562C115.134 325.408 114.768 325.246 114.451 325.074C114.143 324.893 113.886 324.689 113.677 324.463C113.469 324.237 113.311 323.979 113.202 323.689C113.103 323.4 113.053 323.065 113.053 322.685C113.053 322.169 113.184 321.731 113.447 321.369C113.709 320.998 114.071 320.713 114.532 320.514C115.003 320.315 115.541 320.215 116.147 320.215C116.681 320.215 117.17 320.265 117.613 320.364C118.056 320.464 118.459 320.595 118.821 320.758L118.441 321.803C118.106 321.658 117.74 321.536 117.342 321.436C116.953 321.337 116.546 321.287 116.12 321.287C115.713 321.287 115.374 321.346 115.102 321.464C114.831 321.581 114.627 321.749 114.492 321.966C114.356 322.174 114.288 322.418 114.288 322.699C114.288 323.024 114.356 323.296 114.492 323.513C114.627 323.73 114.849 323.925 115.157 324.096C115.464 324.268 115.881 324.454 116.405 324.653C116.975 324.861 117.455 325.087 117.844 325.331C118.242 325.567 118.541 325.852 118.74 326.186C118.948 326.521 119.052 326.942 119.052 327.449ZM123.759 330.176C123.116 330.176 122.542 330.045 122.035 329.783C121.537 329.521 121.144 329.113 120.854 328.561C120.574 328.01 120.434 327.304 120.434 326.444C120.434 325.549 120.583 324.82 120.882 324.259C121.18 323.698 121.583 323.287 122.089 323.024C122.605 322.762 123.189 322.631 123.84 322.631C124.211 322.631 124.568 322.671 124.912 322.753C125.256 322.825 125.537 322.916 125.754 323.024L125.387 324.015C125.17 323.934 124.917 323.857 124.627 323.784C124.338 323.712 124.066 323.676 123.813 323.676C123.324 323.676 122.922 323.78 122.605 323.988C122.288 324.196 122.053 324.504 121.899 324.911C121.746 325.318 121.669 325.825 121.669 326.431C121.669 327.01 121.746 327.503 121.899 327.91C122.053 328.317 122.284 328.625 122.592 328.833C122.899 329.041 123.284 329.145 123.745 329.145C124.143 329.145 124.492 329.104 124.79 329.023C125.098 328.941 125.378 328.842 125.632 328.724V329.783C125.387 329.91 125.116 330.005 124.817 330.068C124.528 330.14 124.175 330.176 123.759 330.176ZM133.686 326.39C133.686 326.996 133.604 327.535 133.441 328.005C133.288 328.466 133.061 328.86 132.763 329.186C132.473 329.511 132.116 329.76 131.691 329.932C131.275 330.095 130.809 330.176 130.293 330.176C129.813 330.176 129.37 330.095 128.963 329.932C128.556 329.76 128.203 329.511 127.904 329.186C127.606 328.86 127.37 328.466 127.199 328.005C127.036 327.535 126.954 326.996 126.954 326.39C126.954 325.585 127.09 324.906 127.361 324.354C127.633 323.793 128.022 323.368 128.529 323.079C129.035 322.78 129.637 322.631 130.334 322.631C130.994 322.631 131.573 322.78 132.071 323.079C132.577 323.368 132.971 323.793 133.251 324.354C133.541 324.906 133.686 325.585 133.686 326.39ZM128.189 326.39C128.189 326.96 128.262 327.458 128.406 327.883C128.56 328.299 128.795 328.62 129.112 328.846C129.429 329.073 129.831 329.186 130.32 329.186C130.809 329.186 131.211 329.073 131.528 328.846C131.845 328.62 132.075 328.299 132.22 327.883C132.374 327.458 132.451 326.96 132.451 326.39C132.451 325.811 132.374 325.318 132.22 324.911C132.066 324.504 131.831 324.191 131.514 323.974C131.207 323.748 130.804 323.635 130.306 323.635C129.565 323.635 129.026 323.879 128.691 324.368C128.357 324.856 128.189 325.531 128.189 326.39ZM138.971 322.631C139.107 322.631 139.252 322.64 139.406 322.658C139.569 322.667 139.709 322.685 139.826 322.712L139.677 323.811C139.559 323.784 139.428 323.762 139.284 323.744C139.148 323.726 139.017 323.716 138.89 323.716C138.609 323.716 138.343 323.775 138.089 323.893C137.836 324.011 137.61 324.178 137.411 324.395C137.212 324.603 137.053 324.856 136.936 325.155C136.827 325.454 136.773 325.788 136.773 326.159V330.041H135.579V322.766H136.556L136.691 324.096H136.746C136.899 323.825 137.085 323.581 137.302 323.364C137.519 323.137 137.768 322.961 138.049 322.834C138.329 322.699 138.637 322.631 138.971 322.631ZM143.729 322.631C144.353 322.631 144.887 322.766 145.33 323.038C145.783 323.309 146.127 323.694 146.362 324.191C146.606 324.68 146.728 325.255 146.728 325.915V326.634H141.747C141.766 327.458 141.974 328.086 142.372 328.521C142.779 328.946 143.344 329.159 144.068 329.159C144.53 329.159 144.937 329.118 145.29 329.036C145.652 328.946 146.022 328.819 146.402 328.656V329.701C146.032 329.864 145.665 329.982 145.303 330.054C144.941 330.136 144.512 330.176 144.014 330.176C143.326 330.176 142.716 330.036 142.182 329.756C141.657 329.475 141.245 329.059 140.947 328.507C140.657 327.946 140.512 327.263 140.512 326.458C140.512 325.662 140.644 324.979 140.906 324.409C141.177 323.839 141.553 323.4 142.032 323.092C142.521 322.785 143.087 322.631 143.729 322.631ZM143.715 323.608C143.145 323.608 142.693 323.793 142.358 324.164C142.032 324.526 141.838 325.033 141.775 325.684H145.48C145.48 325.268 145.416 324.906 145.29 324.599C145.163 324.291 144.968 324.051 144.706 323.879C144.453 323.698 144.122 323.608 143.715 323.608Z" fill="#666666" />
                      <path d="M151.378 329.556H291.969" stroke="#E3E3E3" stroke-width="0.969388" stroke-linecap="square" stroke-dasharray="0 3.88" />
                      <path d="M318.746 330.041H312.34V329.05L314.878 326.485C315.367 325.996 315.778 325.562 316.113 325.182C316.448 324.802 316.701 324.431 316.873 324.069C317.045 323.698 317.131 323.296 317.131 322.861C317.131 322.328 316.972 321.925 316.656 321.654C316.339 321.373 315.927 321.233 315.421 321.233C314.95 321.233 314.534 321.314 314.172 321.477C313.819 321.64 313.457 321.866 313.087 322.156L312.449 321.355C312.702 321.138 312.978 320.943 313.277 320.771C313.584 320.6 313.914 320.464 314.267 320.364C314.629 320.265 315.014 320.215 315.421 320.215C316.027 320.215 316.547 320.319 316.982 320.527C317.416 320.735 317.751 321.034 317.986 321.423C318.23 321.803 318.352 322.26 318.352 322.794C318.352 323.174 318.293 323.536 318.176 323.879C318.058 324.214 317.891 324.544 317.674 324.87C317.457 325.196 317.194 325.526 316.887 325.861C316.579 326.196 316.24 326.544 315.869 326.906L313.847 328.901V328.955H318.746V330.041ZM326.553 325.182C326.553 325.969 326.494 326.671 326.377 327.286C326.259 327.901 326.069 328.426 325.807 328.86C325.553 329.285 325.218 329.611 324.802 329.837C324.395 330.063 323.902 330.176 323.323 330.176C322.599 330.176 321.997 329.977 321.518 329.579C321.047 329.181 320.695 328.611 320.459 327.869C320.233 327.118 320.12 326.223 320.12 325.182C320.12 324.133 320.224 323.237 320.432 322.495C320.649 321.753 320.993 321.188 321.464 320.799C321.934 320.401 322.554 320.201 323.323 320.201C324.047 320.201 324.648 320.401 325.128 320.799C325.607 321.188 325.965 321.753 326.2 322.495C326.435 323.237 326.553 324.133 326.553 325.182ZM321.314 325.182C321.314 326.069 321.378 326.806 321.504 327.394C321.64 327.982 321.853 328.426 322.142 328.724C322.441 329.014 322.834 329.159 323.323 329.159C323.812 329.159 324.201 329.014 324.49 328.724C324.789 328.435 325.006 327.996 325.142 327.408C325.277 326.811 325.345 326.069 325.345 325.182C325.345 324.296 325.277 323.563 325.142 322.984C325.006 322.396 324.789 321.957 324.49 321.667C324.201 321.369 323.812 321.219 323.323 321.219C322.834 321.219 322.441 321.369 322.142 321.667C321.853 321.957 321.64 322.396 321.504 322.984C321.378 323.563 321.314 324.296 321.314 325.182ZM329.868 320.215C330.538 320.215 331.044 320.482 331.388 321.016C331.732 321.541 331.904 322.282 331.904 323.241C331.904 324.201 331.736 324.951 331.402 325.494C331.076 326.028 330.565 326.295 329.868 326.295C329.443 326.295 329.081 326.173 328.782 325.929C328.484 325.684 328.258 325.336 328.104 324.884C327.959 324.422 327.887 323.875 327.887 323.241C327.887 322.282 328.045 321.541 328.362 321.016C328.678 320.482 329.18 320.215 329.868 320.215ZM329.868 321.056C329.524 321.056 329.271 321.242 329.108 321.613C328.954 321.975 328.877 322.518 328.877 323.241C328.877 323.965 328.954 324.513 329.108 324.884C329.271 325.255 329.524 325.44 329.868 325.44C330.221 325.44 330.483 325.259 330.655 324.897C330.827 324.526 330.913 323.974 330.913 323.241C330.913 322.518 330.827 321.975 330.655 321.613C330.483 321.242 330.221 321.056 329.868 321.056ZM336.07 320.351L330.696 330.041H329.651L335.025 320.351H336.07ZM335.799 324.096C336.242 324.096 336.613 324.219 336.912 324.463C337.21 324.698 337.436 325.042 337.59 325.494C337.753 325.938 337.834 326.481 337.834 327.123C337.834 328.082 337.667 328.833 337.332 329.376C337.007 329.91 336.495 330.176 335.799 330.176C335.373 330.176 335.012 330.054 334.713 329.81C334.414 329.566 334.188 329.217 334.034 328.765C333.89 328.304 333.817 327.756 333.817 327.123C333.817 326.164 333.976 325.422 334.292 324.897C334.609 324.363 335.111 324.096 335.799 324.096ZM335.799 324.951C335.455 324.951 335.202 325.132 335.039 325.494C334.885 325.856 334.808 326.399 334.808 327.123C334.808 327.856 334.885 328.408 335.039 328.779C335.202 329.141 335.455 329.321 335.799 329.321C336.152 329.321 336.414 329.141 336.586 328.779C336.758 328.417 336.844 327.865 336.844 327.123C336.844 326.399 336.758 325.856 336.586 325.494C336.414 325.132 336.152 324.951 335.799 324.951Z" fill="#181818" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M304.127 318.627L298.841 325.348C298.793 325.41 298.762 325.484 298.754 325.562C298.746 325.641 298.76 325.72 298.795 325.79C298.83 325.861 298.884 325.92 298.951 325.962C299.019 326.004 299.097 326.026 299.176 326.026H302.981L301.809 330.659C301.797 330.708 301.796 330.758 301.806 330.807C301.817 330.856 301.838 330.902 301.869 330.941C301.9 330.98 301.94 331.012 301.985 331.034C302.031 331.056 302.081 331.067 302.131 331.067H302.357C302.419 331.067 302.481 331.053 302.537 331.027C302.593 331.001 302.643 330.963 302.683 330.916L308.347 324.194C308.399 324.133 308.432 324.058 308.442 323.979C308.453 323.9 308.44 323.819 308.405 323.747C308.371 323.675 308.317 323.614 308.248 323.571C308.18 323.528 308.101 323.505 308.02 323.506H304.255L305.035 318.879C305.043 318.828 305.041 318.776 305.027 318.726C305.013 318.676 304.988 318.63 304.954 318.591C304.92 318.551 304.878 318.52 304.831 318.498C304.784 318.476 304.732 318.465 304.68 318.465H304.463C304.398 318.465 304.334 318.479 304.276 318.507C304.218 318.535 304.167 318.576 304.127 318.627Z" fill="#48C695" />
                      <g filter="url(#filter1_dd_400_1743)">
                        <path d="M149 224.11C149 215.489 155.989 208.5 164.61 208.5H379.39C388.011 208.5 395 215.489 395 224.11V279.89C395 288.511 388.011 295.5 379.39 295.5H164.61C155.989 295.5 149 288.511 149 279.89V224.11Z" fill="black" />
                        <path d="M164.609 208.891H379.391C387.796 208.891 394.609 215.704 394.609 224.109V279.891C394.609 288.296 387.796 295.109 379.391 295.109H164.609C156.204 295.109 149.391 288.296 149.391 279.891V224.109C149.391 215.704 156.204 208.891 164.609 208.891Z" stroke="#ECEFF3" stroke-width="0.780488" />
                      </g>
                      <mask id="path-29-inside-1_400_1743" fill="white">
                        <path d="M166 222.5H378V242.866H166V222.5Z" />
                      </mask>
                      <path d="M166 222.5H378V242.866H166V222.5Z" fill="black" />
                      <path d="M378 242.866V241.866H166V242.866V243.866H378V242.866Z" fill="#4C5B76" mask="url(#path-29-inside-1_400_1743)" />
                      <path d="M166.244 225.398H171.794V226.432H169.602V232.5H168.435V226.432H166.244V225.398ZM172.716 232.236C172.31 232.013 172.006 231.709 171.782 231.303C171.559 230.897 171.458 230.43 171.458 229.903C171.458 229.385 171.559 228.928 171.782 228.523C172.006 228.117 172.31 227.802 172.716 227.579C173.122 227.356 173.578 227.244 174.106 227.244C174.623 227.244 175.08 227.356 175.486 227.579C175.892 227.802 176.196 228.117 176.419 228.523C176.643 228.928 176.754 229.385 176.754 229.903C176.754 230.43 176.643 230.897 176.419 231.303C176.196 231.709 175.892 232.013 175.486 232.236C175.08 232.459 174.623 232.561 174.106 232.561C173.578 232.561 173.122 232.459 172.716 232.236ZM175.212 231.151C175.496 230.826 175.638 230.41 175.638 229.903C175.638 229.395 175.496 228.989 175.212 228.665C174.928 228.34 174.563 228.178 174.106 228.178C173.639 228.178 173.274 228.34 173 228.665C172.716 228.989 172.584 229.395 172.584 229.903C172.584 230.41 172.716 230.826 173 231.151C173.274 231.475 173.639 231.627 174.106 231.627C174.563 231.627 174.928 231.475 175.212 231.151ZM177.931 228.269H177.027V227.305H177.931V225.854H179.036V227.305H180.284V228.269H179.036V230.978C179.036 231.181 179.077 231.333 179.158 231.414C179.239 231.496 179.371 231.536 179.574 231.536H180.406V232.5H179.351C178.854 232.5 178.489 232.388 178.265 232.155C178.042 231.932 177.931 231.577 177.931 231.09V228.269ZM185.907 231.546V232.5H185.328C184.983 232.5 184.74 232.429 184.598 232.287C184.445 232.145 184.374 231.942 184.374 231.668C183.979 232.267 183.411 232.561 182.66 232.561C182.071 232.561 181.605 232.429 181.26 232.155C180.904 231.891 180.732 231.516 180.732 231.039C180.732 230.511 180.915 230.095 181.3 229.811C181.676 229.527 182.223 229.375 182.954 229.375H184.263V229.06C184.263 228.776 184.161 228.543 183.958 228.381C183.756 228.218 183.471 228.127 183.116 228.127C182.792 228.127 182.528 228.198 182.325 228.34C182.122 228.482 182 228.665 181.96 228.888H180.884C180.935 228.37 181.168 227.965 181.574 227.68C181.98 227.396 182.508 227.244 183.167 227.244C183.857 227.244 184.395 227.407 184.78 227.731C185.156 228.056 185.349 228.523 185.349 229.131V231.181C185.349 231.424 185.46 231.546 185.693 231.546H185.907ZM184.263 230.187H182.903C182.558 230.187 182.305 230.258 182.122 230.39C181.939 230.521 181.848 230.714 181.848 230.968C181.848 231.191 181.929 231.374 182.102 231.506C182.274 231.648 182.508 231.709 182.812 231.709C183.258 231.709 183.613 231.587 183.867 231.343C184.121 231.1 184.253 230.775 184.263 230.369V230.187ZM186.503 225.398H187.599V232.5H186.503V225.398ZM195.318 227.569C195.683 227.782 195.977 228.086 196.19 228.482C196.393 228.888 196.505 229.355 196.505 229.903C196.505 230.43 196.393 230.887 196.19 231.293C195.977 231.698 195.683 232.003 195.318 232.226C194.942 232.449 194.516 232.561 194.05 232.561C193.664 232.561 193.329 232.49 193.045 232.348C192.761 232.206 192.528 232.003 192.355 231.749L192.223 232.5H191.269V225.398H192.365V228.076C192.771 227.528 193.339 227.244 194.05 227.244C194.516 227.244 194.942 227.356 195.318 227.569ZM194.963 231.161C195.247 230.836 195.389 230.42 195.389 229.903C195.389 229.395 195.247 228.989 194.963 228.665C194.679 228.34 194.313 228.178 193.867 228.178C193.41 228.178 193.045 228.34 192.771 228.655C192.487 228.979 192.355 229.385 192.355 229.892C192.355 230.41 192.487 230.826 192.771 231.151C193.045 231.475 193.41 231.638 193.867 231.638C194.313 231.638 194.679 231.485 194.963 231.161ZM202.355 231.546V232.5H201.776C201.431 232.5 201.188 232.429 201.046 232.287C200.894 232.145 200.823 231.942 200.823 231.668C200.427 232.267 199.859 232.561 199.108 232.561C198.519 232.561 198.053 232.429 197.708 232.155C197.353 231.891 197.18 231.516 197.18 231.039C197.18 230.511 197.363 230.095 197.748 229.811C198.124 229.527 198.672 229.375 199.402 229.375H200.711V229.06C200.711 228.776 200.61 228.543 200.407 228.381C200.204 228.218 199.92 228.127 199.564 228.127C199.24 228.127 198.976 228.198 198.773 228.34C198.57 228.482 198.448 228.665 198.408 228.888H197.332C197.383 228.37 197.616 227.965 198.022 227.68C198.428 227.396 198.956 227.244 199.615 227.244C200.305 227.244 200.843 227.407 201.228 227.731C201.604 228.056 201.797 228.523 201.797 229.131V231.181C201.797 231.424 201.908 231.546 202.142 231.546H202.355ZM200.711 230.187H199.351C199.006 230.187 198.753 230.258 198.57 230.39C198.388 230.521 198.296 230.714 198.296 230.968C198.296 231.191 198.377 231.374 198.55 231.506C198.722 231.648 198.956 231.709 199.26 231.709C199.707 231.709 200.062 231.587 200.315 231.343C200.569 231.1 200.701 230.775 200.711 230.369V230.187ZM202.952 225.398H204.047V232.5H202.952V225.398ZM210.093 231.546V232.5H209.515C209.17 232.5 208.926 232.429 208.784 232.287C208.632 232.145 208.561 231.942 208.561 231.668C208.165 232.267 207.597 232.561 206.846 232.561C206.258 232.561 205.791 232.429 205.446 232.155C205.091 231.891 204.919 231.516 204.919 231.039C204.919 230.511 205.101 230.095 205.487 229.811C205.862 229.527 206.41 229.375 207.141 229.375H208.45V229.06C208.45 228.776 208.348 228.543 208.145 228.381C207.942 228.218 207.658 228.127 207.303 228.127C206.978 228.127 206.715 228.198 206.512 228.34C206.309 228.482 206.187 228.665 206.146 228.888H205.071C205.122 228.37 205.355 227.965 205.761 227.68C206.167 227.396 206.694 227.244 207.354 227.244C208.044 227.244 208.581 227.407 208.967 227.731C209.342 228.056 209.535 228.523 209.535 229.131V231.181C209.535 231.424 209.647 231.546 209.88 231.546H210.093ZM208.45 230.187H207.09C206.745 230.187 206.491 230.258 206.309 230.39C206.126 230.521 206.035 230.714 206.035 230.968C206.035 231.191 206.116 231.374 206.288 231.506C206.461 231.648 206.694 231.709 206.999 231.709C207.445 231.709 207.8 231.587 208.054 231.343C208.308 231.1 208.439 230.775 208.45 230.369V230.187ZM214.931 227.812C215.317 228.198 215.52 228.807 215.52 229.639V232.5H214.414V229.7C214.414 229.213 214.302 228.837 214.099 228.573C213.886 228.32 213.582 228.188 213.176 228.188C212.74 228.188 212.395 228.34 212.151 228.644C211.908 228.949 211.786 229.355 211.786 229.882V232.5H210.69V227.305H211.644L211.766 227.985C212.151 227.498 212.709 227.244 213.43 227.244C214.038 227.244 214.546 227.437 214.931 227.812ZM220.524 232.054C220.098 232.399 219.56 232.561 218.911 232.561C218.393 232.561 217.937 232.459 217.551 232.236C217.156 232.013 216.851 231.698 216.638 231.293C216.425 230.887 216.324 230.42 216.324 229.892C216.324 229.365 216.425 228.908 216.648 228.502C216.861 228.107 217.166 227.802 217.561 227.579C217.957 227.356 218.414 227.244 218.941 227.244C219.591 227.244 220.118 227.417 220.534 227.762C220.94 228.107 221.204 228.563 221.305 229.152H220.179C220.098 228.857 219.956 228.624 219.733 228.441C219.51 228.269 219.236 228.178 218.911 228.178C218.465 228.178 218.109 228.34 217.846 228.655C217.582 228.979 217.45 229.385 217.45 229.892C217.45 230.41 217.582 230.826 217.846 231.151C218.109 231.475 218.465 231.627 218.911 231.627C219.246 231.627 219.53 231.546 219.753 231.364C219.976 231.181 220.118 230.937 220.189 230.633H221.305C221.204 231.242 220.94 231.709 220.524 232.054ZM222.217 228.512C222.43 228.107 222.724 227.802 223.11 227.579C223.495 227.356 223.931 227.244 224.429 227.244C224.926 227.244 225.362 227.346 225.748 227.549C226.133 227.752 226.427 228.046 226.651 228.411C226.874 228.786 226.985 229.223 226.996 229.72C226.996 229.862 226.985 229.994 226.965 230.136H223.049V230.197C223.069 230.653 223.211 231.008 223.475 231.272C223.728 231.536 224.073 231.668 224.5 231.668C224.834 231.668 225.119 231.597 225.352 231.435C225.575 231.272 225.727 231.049 225.808 230.755H226.904C226.803 231.282 226.549 231.719 226.133 232.054C225.717 232.399 225.2 232.561 224.581 232.561C224.033 232.561 223.566 232.459 223.16 232.236C222.754 232.013 222.45 231.709 222.227 231.303C222.004 230.907 221.902 230.44 221.902 229.913C221.902 229.385 222.004 228.918 222.217 228.512ZM225.88 229.334C225.829 228.959 225.677 228.665 225.423 228.452C225.169 228.239 224.855 228.127 224.469 228.127C224.104 228.127 223.8 228.239 223.536 228.462C223.272 228.685 223.13 228.969 223.089 229.334H225.88ZM231.502 225.418C231.624 225.54 231.695 225.702 231.695 225.885C231.695 226.077 231.624 226.24 231.502 226.361C231.37 226.483 231.208 226.544 231.025 226.544C230.833 226.544 230.67 226.483 230.549 226.361C230.417 226.24 230.356 226.077 230.356 225.885C230.356 225.702 230.417 225.54 230.549 225.418C230.67 225.296 230.833 225.225 231.025 225.225C231.208 225.225 231.37 225.296 231.502 225.418ZM230.478 227.305H231.573V232.5H230.478V227.305ZM236.889 227.812C237.274 228.198 237.477 228.807 237.477 229.639V232.5H236.371V229.7C236.371 229.213 236.26 228.837 236.057 228.573C235.844 228.32 235.539 228.188 235.133 228.188C234.697 228.188 234.352 228.34 234.109 228.644C233.865 228.949 233.743 229.355 233.743 229.882V232.5H232.648V227.305H233.601L233.723 227.985C234.109 227.498 234.667 227.244 235.387 227.244C235.996 227.244 236.503 227.437 236.889 227.812ZM244.591 226.361C244.469 226.24 244.408 226.077 244.408 225.885C244.408 225.702 244.469 225.54 244.601 225.418C244.722 225.296 244.885 225.225 245.078 225.225C245.26 225.225 245.423 225.296 245.544 225.418C245.666 225.54 245.737 225.702 245.737 225.885C245.737 226.077 245.666 226.24 245.544 226.361C245.423 226.483 245.26 226.544 245.078 226.544C244.875 226.544 244.712 226.483 244.591 226.361ZM245.625 232.5H244.52V228.269H242.511V232.5H241.405V228.269H240.502V227.305H241.405V226.788C241.405 226.331 241.516 225.986 241.76 225.753C241.993 225.519 242.358 225.398 242.856 225.398H243.779V226.361H243.008C242.825 226.361 242.703 226.402 242.622 226.483C242.541 226.564 242.511 226.696 242.511 226.869V227.305H245.625V232.5ZM251.66 231.546V232.5H251.081C250.736 232.5 250.493 232.429 250.351 232.287C250.199 232.145 250.128 231.942 250.128 231.668C249.732 232.267 249.164 232.561 248.413 232.561C247.824 232.561 247.358 232.429 247.013 232.155C246.657 231.891 246.485 231.516 246.485 231.039C246.485 230.511 246.668 230.095 247.053 229.811C247.429 229.527 247.976 229.375 248.707 229.375H250.016V229.06C250.016 228.776 249.914 228.543 249.712 228.381C249.509 228.218 249.224 228.127 248.869 228.127C248.545 228.127 248.281 228.198 248.078 228.34C247.875 228.482 247.753 228.665 247.713 228.888H246.637C246.688 228.37 246.921 227.965 247.327 227.68C247.733 227.396 248.261 227.244 248.92 227.244C249.61 227.244 250.148 227.407 250.533 227.731C250.909 228.056 251.102 228.523 251.102 229.131V231.181C251.102 231.424 251.213 231.546 251.447 231.546H251.66ZM250.016 230.187H248.656C248.311 230.187 248.058 230.258 247.875 230.39C247.692 230.521 247.601 230.714 247.601 230.968C247.601 231.191 247.682 231.374 247.855 231.506C248.027 231.648 248.261 231.709 248.565 231.709C249.011 231.709 249.367 231.587 249.62 231.343C249.874 231.1 250.006 230.775 250.016 230.369V230.187ZM252.591 228.269H251.688V227.305H252.591V225.854H253.697V227.305H254.945V228.269H253.697V230.978C253.697 231.181 253.738 231.333 253.819 231.414C253.9 231.496 254.032 231.536 254.235 231.536H255.067V232.5H254.012C253.515 232.5 253.149 232.388 252.926 232.155C252.703 231.932 252.591 231.577 252.591 231.09V228.269Z" fill="white" />
                      <rect width="208" height="47" transform="translate(170 242.5)" fill="black" />
                      <path d="M178.91 266.558C179.819 266.734 180.589 267.145 181.22 267.79C181.851 268.421 182.166 269.235 182.166 270.232C182.166 271.097 181.931 271.867 181.462 272.542C181.007 273.202 180.355 273.715 179.504 274.082C178.653 274.449 177.671 274.632 176.556 274.632C174.855 274.632 173.498 274.199 172.486 273.334C171.474 272.454 170.968 271.259 170.968 269.748H172.86C172.875 270.745 173.227 271.537 173.916 272.124C174.62 272.696 175.537 272.982 176.666 272.982C177.707 272.982 178.565 272.718 179.24 272.19C179.929 271.662 180.274 270.965 180.274 270.1C180.274 269.279 179.944 268.633 179.284 268.164C178.624 267.695 177.693 267.46 176.49 267.46H175.17V265.854H176.38C177.509 265.854 178.375 265.605 178.976 265.106C179.577 264.607 179.878 263.955 179.878 263.148C179.878 262.371 179.57 261.755 178.954 261.3C178.353 260.845 177.575 260.618 176.622 260.618C175.625 260.618 174.811 260.875 174.18 261.388C173.564 261.887 173.249 262.569 173.234 263.434H171.386C171.401 262.041 171.877 260.948 172.816 260.156C173.755 259.364 175.001 258.968 176.556 258.968C177.612 258.968 178.536 259.137 179.328 259.474C180.12 259.811 180.721 260.288 181.132 260.904C181.557 261.52 181.77 262.231 181.77 263.038C181.77 263.977 181.513 264.754 181 265.37C180.487 265.986 179.79 266.382 178.91 266.558ZM184.722 272.19C185.25 272.19 185.668 272.41 185.976 272.85C186.298 273.275 186.46 273.803 186.46 274.434C186.46 275.373 186.181 276.106 185.624 276.634C185.081 277.162 184.326 277.441 183.358 277.47V276.436C184.003 276.421 184.472 276.238 184.766 275.886C185.059 275.534 185.206 275.131 185.206 274.676C185.206 274.544 185.198 274.449 185.184 274.39C185.008 274.566 184.758 274.654 184.436 274.654C184.098 274.654 183.82 274.551 183.6 274.346C183.38 274.141 183.27 273.847 183.27 273.466C183.27 273.099 183.394 272.799 183.644 272.564C183.908 272.315 184.267 272.19 184.722 272.19ZM191.27 259.1V274.5H189.422V263.632C189.216 263.823 188.864 263.918 188.366 263.918H185.88V262.268H188.388C188.74 262.268 189.004 262.151 189.18 261.916C189.37 261.667 189.466 261.344 189.466 260.948V259.1H191.27ZM203.946 261.52C204.328 262.195 204.621 262.979 204.826 263.874C205.046 264.769 205.156 265.722 205.156 266.734C205.156 268.347 204.922 269.748 204.452 270.936C203.998 272.124 203.33 273.041 202.45 273.686C201.57 274.317 200.522 274.632 199.304 274.632C197.911 274.632 196.76 274.251 195.85 273.488C194.956 272.711 194.413 271.677 194.222 270.386H196.07C196.246 271.193 196.613 271.831 197.17 272.3C197.742 272.769 198.483 273.004 199.392 273.004C200.712 273.004 201.732 272.461 202.45 271.376C203.184 270.291 203.55 268.861 203.55 267.086L203.528 266.338C203.484 266.529 203.44 266.668 203.396 266.756C203.044 267.533 202.494 268.149 201.746 268.604C200.998 269.059 200.118 269.286 199.106 269.286C198.094 269.286 197.2 269.073 196.422 268.648C195.645 268.223 195.036 267.621 194.596 266.844C194.156 266.067 193.936 265.165 193.936 264.138C193.936 263.155 194.164 262.275 194.618 261.498C195.073 260.706 195.704 260.09 196.51 259.65C197.317 259.195 198.241 258.968 199.282 258.968C200.324 258.968 201.233 259.195 202.01 259.65C202.802 260.09 203.448 260.713 203.946 261.52ZM195.784 264.138C195.784 265.179 196.092 266.03 196.708 266.69C197.339 267.335 198.182 267.658 199.238 267.658C200.309 267.658 201.174 267.328 201.834 266.668C202.494 266.008 202.824 265.15 202.824 264.094C202.824 263.053 202.502 262.209 201.856 261.564C201.211 260.919 200.36 260.596 199.304 260.596C198.248 260.596 197.398 260.926 196.752 261.586C196.107 262.246 195.784 263.097 195.784 264.138ZM215.09 266.558C215.999 266.734 216.769 267.145 217.4 267.79C218.03 268.421 218.346 269.235 218.346 270.232C218.346 271.097 218.111 271.867 217.642 272.542C217.187 273.202 216.534 273.715 215.684 274.082C214.833 274.449 213.85 274.632 212.736 274.632C211.034 274.632 209.678 274.199 208.666 273.334C207.654 272.454 207.148 271.259 207.148 269.748H209.04C209.054 270.745 209.406 271.537 210.096 272.124C210.8 272.696 211.716 272.982 212.846 272.982C213.887 272.982 214.745 272.718 215.42 272.19C216.109 271.662 216.454 270.965 216.454 270.1C216.454 269.279 216.124 268.633 215.464 268.164C214.804 267.695 213.872 267.46 212.67 267.46H211.35V265.854H212.56C213.689 265.854 214.554 265.605 215.156 265.106C215.757 264.607 216.058 263.955 216.058 263.148C216.058 262.371 215.75 261.755 215.134 261.3C214.532 260.845 213.755 260.618 212.802 260.618C211.804 260.618 210.99 260.875 210.36 261.388C209.744 261.887 209.428 262.569 209.414 263.434H207.566C207.58 262.041 208.057 260.948 208.996 260.156C209.934 259.364 211.181 258.968 212.736 258.968C213.792 258.968 214.716 259.137 215.508 259.474C216.3 259.811 216.901 260.288 217.312 260.904C217.737 261.52 217.95 262.231 217.95 263.038C217.95 263.977 217.693 264.754 217.18 265.37C216.666 265.986 215.97 266.382 215.09 266.558ZM220.901 272.19C221.429 272.19 221.847 272.41 222.155 272.85C222.478 273.275 222.639 273.803 222.639 274.434C222.639 275.373 222.361 276.106 221.803 276.634C221.261 277.162 220.505 277.441 219.537 277.47V276.436C220.183 276.421 220.652 276.238 220.945 275.886C221.239 275.534 221.385 275.131 221.385 274.676C221.385 274.544 221.378 274.449 221.363 274.39C221.187 274.566 220.938 274.654 220.615 274.654C220.278 274.654 219.999 274.551 219.779 274.346C219.559 274.141 219.449 273.847 219.449 273.466C219.449 273.099 219.574 272.799 219.823 272.564C220.087 272.315 220.447 272.19 220.901 272.19ZM223.272 269.088L230.994 259.1H233.194V269.044H235.68V270.738H233.194V274.5H231.346V270.738H223.272V269.088ZM225.252 269.044H231.346V261.168L225.252 269.044ZM247.237 261.52C247.619 262.195 247.912 262.979 248.117 263.874C248.337 264.769 248.447 265.722 248.447 266.734C248.447 268.347 248.213 269.748 247.743 270.936C247.289 272.124 246.621 273.041 245.741 273.686C244.861 274.317 243.813 274.632 242.595 274.632C241.202 274.632 240.051 274.251 239.141 273.488C238.247 272.711 237.704 271.677 237.513 270.386H239.361C239.537 271.193 239.904 271.831 240.461 272.3C241.033 272.769 241.774 273.004 242.683 273.004C244.003 273.004 245.023 272.461 245.741 271.376C246.475 270.291 246.841 268.861 246.841 267.086L246.819 266.338C246.775 266.529 246.731 266.668 246.687 266.756C246.335 267.533 245.785 268.149 245.037 268.604C244.289 269.059 243.409 269.286 242.397 269.286C241.385 269.286 240.491 269.073 239.713 268.648C238.936 268.223 238.327 267.621 237.887 266.844C237.447 266.067 237.227 265.165 237.227 264.138C237.227 263.155 237.455 262.275 237.909 261.498C238.364 260.706 238.995 260.09 239.801 259.65C240.608 259.195 241.532 258.968 242.573 258.968C243.615 258.968 244.524 259.195 245.301 259.65C246.093 260.09 246.739 260.713 247.237 261.52ZM239.075 264.138C239.075 265.179 239.383 266.03 239.999 266.69C240.63 267.335 241.473 267.658 242.529 267.658C243.6 267.658 244.465 267.328 245.125 266.668C245.785 266.008 246.115 265.15 246.115 264.094C246.115 263.053 245.793 262.209 245.147 261.564C244.502 260.919 243.651 260.596 242.595 260.596C241.539 260.596 240.689 260.926 240.043 261.586C239.398 262.246 239.075 263.097 239.075 264.138ZM258.227 266.514C259.239 266.719 260.06 267.159 260.691 267.834C261.321 268.494 261.637 269.337 261.637 270.364C261.637 271.2 261.409 271.941 260.955 272.586C260.515 273.231 259.869 273.737 259.019 274.104C258.183 274.456 257.2 274.632 256.071 274.632C254.941 274.632 253.951 274.456 253.101 274.104C252.265 273.737 251.619 273.231 251.165 272.586C250.725 271.941 250.505 271.2 250.505 270.364C250.505 269.352 250.82 268.516 251.451 267.856C252.081 267.181 252.903 266.734 253.915 266.514C253.049 266.338 252.338 265.942 251.781 265.326C251.223 264.695 250.945 263.933 250.945 263.038C250.945 262.231 251.15 261.52 251.561 260.904C251.986 260.288 252.587 259.811 253.365 259.474C254.142 259.122 255.044 258.946 256.071 258.946C257.097 258.946 257.999 259.122 258.777 259.474C259.554 259.811 260.148 260.288 260.559 260.904C260.984 261.52 261.197 262.231 261.197 263.038C261.197 263.918 260.918 264.681 260.361 265.326C259.803 265.957 259.092 266.353 258.227 266.514ZM252.771 263.038C252.771 263.801 253.079 264.424 253.695 264.908C254.311 265.377 255.103 265.612 256.071 265.612C257.039 265.612 257.831 265.377 258.447 264.908C259.063 264.424 259.371 263.801 259.371 263.038C259.371 262.29 259.063 261.681 258.447 261.212C257.831 260.728 257.039 260.486 256.071 260.486C255.103 260.486 254.311 260.728 253.695 261.212C253.079 261.681 252.771 262.29 252.771 263.038ZM256.071 273.114C257.156 273.114 258.043 272.85 258.733 272.322C259.437 271.794 259.789 271.119 259.789 270.298C259.789 269.755 259.627 269.264 259.305 268.824C258.982 268.384 258.535 268.039 257.963 267.79C257.405 267.541 256.775 267.416 256.071 267.416C255.367 267.416 254.729 267.541 254.157 267.79C253.599 268.039 253.159 268.384 252.837 268.824C252.514 269.264 252.353 269.755 252.353 270.298C252.353 271.119 252.705 271.794 253.409 272.322C254.113 272.85 255 273.114 256.071 273.114ZM264.235 272.19C264.763 272.19 265.181 272.41 265.489 272.85C265.812 273.275 265.973 273.803 265.973 274.434C265.973 275.373 265.695 276.106 265.137 276.634C264.595 277.162 263.839 277.441 262.871 277.47V276.436C263.517 276.421 263.986 276.238 264.279 275.886C264.573 275.534 264.719 275.131 264.719 274.676C264.719 274.544 264.712 274.449 264.697 274.39C264.521 274.566 264.272 274.654 263.949 274.654C263.612 274.654 263.333 274.551 263.113 274.346C262.893 274.141 262.783 273.847 262.783 273.466C262.783 273.099 262.908 272.799 263.157 272.564C263.421 272.315 263.781 272.19 264.235 272.19ZM266.606 269.088L274.328 259.1H276.528V269.044H279.014V270.738H276.528V274.5H274.68V270.738H266.606V269.088ZM268.586 269.044H274.68V261.168L268.586 269.044ZM284.791 259.1V274.5H282.943V263.632C282.738 263.823 282.386 263.918 281.887 263.918H279.401V262.268H281.909C282.261 262.268 282.525 262.151 282.701 261.916C282.892 261.667 282.987 261.344 282.987 260.948V259.1H284.791ZM297.468 261.52C297.849 262.195 298.142 262.979 298.348 263.874C298.568 264.769 298.678 265.722 298.678 266.734C298.678 268.347 298.443 269.748 297.974 270.936C297.519 272.124 296.852 273.041 295.972 273.686C295.092 274.317 294.043 274.632 292.826 274.632C291.432 274.632 290.281 274.251 289.372 273.488C288.477 272.711 287.934 271.677 287.744 270.386H289.592C289.768 271.193 290.134 271.831 290.692 272.3C291.264 272.769 292.004 273.004 292.914 273.004C294.234 273.004 295.253 272.461 295.972 271.376C296.705 270.291 297.072 268.861 297.072 267.086L297.05 266.338C297.006 266.529 296.962 266.668 296.918 266.756C296.566 267.533 296.016 268.149 295.268 268.604C294.52 269.059 293.64 269.286 292.628 269.286C291.616 269.286 290.721 269.073 289.944 268.648C289.166 268.223 288.558 267.621 288.118 266.844C287.678 266.067 287.458 265.165 287.458 264.138C287.458 263.155 287.685 262.275 288.14 261.498C288.594 260.706 289.225 260.09 290.032 259.65C290.838 259.195 291.762 258.968 292.804 258.968C293.845 258.968 294.754 259.195 295.532 259.65C296.324 260.09 296.969 260.713 297.468 261.52ZM289.306 264.138C289.306 265.179 289.614 266.03 290.23 266.69C290.86 267.335 291.704 267.658 292.76 267.658C293.83 267.658 294.696 267.328 295.356 266.668C296.016 266.008 296.346 265.15 296.346 264.094C296.346 263.053 296.023 262.209 295.378 261.564C294.732 260.919 293.882 260.596 292.826 260.596C291.77 260.596 290.919 260.926 290.274 261.586C289.628 262.246 289.306 263.097 289.306 264.138ZM299.703 273.4C299.703 273.033 299.821 272.74 300.055 272.52C300.29 272.285 300.591 272.168 300.957 272.168C301.324 272.168 301.625 272.285 301.859 272.52C302.094 272.74 302.211 273.033 302.211 273.4C302.211 273.767 302.094 274.067 301.859 274.302C301.625 274.522 301.324 274.632 300.957 274.632C300.591 274.632 300.29 274.522 300.055 274.302C299.821 274.067 299.703 273.767 299.703 273.4ZM311.533 266.558C312.442 266.734 313.212 267.145 313.843 267.79C314.474 268.421 314.789 269.235 314.789 270.232C314.789 271.097 314.554 271.867 314.085 272.542C313.63 273.202 312.978 273.715 312.127 274.082C311.276 274.449 310.294 274.632 309.179 274.632C307.478 274.632 306.121 274.199 305.109 273.334C304.097 272.454 303.591 271.259 303.591 269.748H305.483C305.498 270.745 305.85 271.537 306.539 272.124C307.243 272.696 308.16 272.982 309.289 272.982C310.33 272.982 311.188 272.718 311.863 272.19C312.552 271.662 312.897 270.965 312.897 270.1C312.897 269.279 312.567 268.633 311.907 268.164C311.247 267.695 310.316 267.46 309.113 267.46H307.793V265.854H309.003C310.132 265.854 310.998 265.605 311.599 265.106C312.2 264.607 312.501 263.955 312.501 263.148C312.501 262.371 312.193 261.755 311.577 261.3C310.976 260.845 310.198 260.618 309.245 260.618C308.248 260.618 307.434 260.875 306.803 261.388C306.187 261.887 305.872 262.569 305.857 263.434H304.009C304.024 262.041 304.5 260.948 305.439 260.156C306.378 259.364 307.624 258.968 309.179 258.968C310.235 258.968 311.159 259.137 311.951 259.474C312.743 259.811 313.344 260.288 313.755 260.904C314.18 261.52 314.393 262.231 314.393 263.038C314.393 263.977 314.136 264.754 313.623 265.37C313.11 265.986 312.413 266.382 311.533 266.558ZM316.32 269.088L324.042 259.1H326.242V269.044H328.728V270.738H326.242V274.5H324.394V270.738H316.32V269.088ZM318.3 269.044H324.394V261.168L318.3 269.044ZM338.322 259.1V268.032C338.322 271.259 339.635 272.872 342.26 272.872C344.915 272.872 346.242 271.259 346.242 268.032V259.1H348.156V267.922C348.156 270.122 347.65 271.794 346.638 272.938C345.641 274.067 344.181 274.632 342.26 274.632C340.339 274.632 338.879 274.067 337.882 272.938C336.899 271.794 336.408 270.122 336.408 267.922V259.1H338.322ZM352.382 269.462C352.456 270.503 352.874 271.339 353.636 271.97C354.399 272.586 355.367 272.894 356.54 272.894C357.596 272.894 358.447 272.667 359.092 272.212C359.752 271.743 360.082 271.097 360.082 270.276C360.082 269.675 359.899 269.198 359.532 268.846C359.18 268.494 358.718 268.237 358.146 268.076C357.589 267.9 356.826 267.731 355.858 267.57C354.318 267.306 353.094 266.873 352.184 266.272C351.275 265.671 350.82 264.695 350.82 263.346C350.82 262.481 351.04 261.718 351.48 261.058C351.92 260.383 352.536 259.863 353.328 259.496C354.135 259.129 355.052 258.946 356.078 258.946C357.164 258.946 358.124 259.144 358.96 259.54C359.796 259.936 360.456 260.493 360.94 261.212C361.424 261.916 361.696 262.73 361.754 263.654H359.862C359.745 262.759 359.342 262.041 358.652 261.498C357.963 260.955 357.105 260.684 356.078 260.684C355.052 260.684 354.238 260.911 353.636 261.366C353.035 261.806 352.734 262.429 352.734 263.236C352.734 263.823 352.91 264.285 353.262 264.622C353.614 264.945 354.069 265.194 354.626 265.37C355.184 265.531 355.946 265.693 356.914 265.854C358.454 266.118 359.686 266.558 360.61 267.174C361.534 267.775 361.996 268.751 361.996 270.1C361.996 270.98 361.762 271.765 361.292 272.454C360.838 273.143 360.192 273.679 359.356 274.06C358.535 274.441 357.589 274.632 356.518 274.632C355.316 274.632 354.267 274.419 353.372 273.994C352.478 273.554 351.781 272.945 351.282 272.168C350.798 271.376 350.534 270.474 350.49 269.462H352.382ZM364.426 259.1H368.98C370.564 259.1 371.935 259.423 373.094 260.068C374.267 260.699 375.162 261.593 375.778 262.752C376.408 263.911 376.724 265.26 376.724 266.8C376.724 268.325 376.408 269.675 375.778 270.848C375.162 272.007 374.267 272.909 373.094 273.554C371.935 274.185 370.564 274.5 368.98 274.5H364.426V259.1ZM368.98 272.74C370.813 272.74 372.236 272.205 373.248 271.134C374.26 270.063 374.766 268.619 374.766 266.8C374.766 264.967 374.26 263.522 373.248 262.466C372.25 261.395 370.828 260.86 368.98 260.86H366.34V272.74H368.98Z" fill="white" />
                    </g>
                    <defs>
                      <filter id="filter0_dd_400_1743" x="-11.4375" y="60.6406" width="414.875" height="341.202" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="2.17969" operator="erode" in="SourceAlpha" result="effect1_dropShadow_400_1743" />
                        <feOffset dy="4.35938" />
                        <feGaussianBlur stdDeviation="3.26953" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.06 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_400_1743" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="4.35938" operator="erode" in="SourceAlpha" result="effect2_dropShadow_400_1743" />
                        <feOffset dy="13.0781" />
                        <feGaussianBlur stdDeviation="10.8984" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.08 0" />
                        <feBlend mode="normal" in2="effect1_dropShadow_400_1743" result="effect2_dropShadow_400_1743" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_400_1743" result="shape" />
                      </filter>
                      <filter id="filter1_dd_400_1743" x="138.122" y="208.5" width="267.756" height="109.878" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="1.56098" operator="erode" in="SourceAlpha" result="effect1_dropShadow_400_1743" />
                        <feOffset dy="3.12195" />
                        <feGaussianBlur stdDeviation="2.34146" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.06 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_400_1743" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="3.12195" operator="erode" in="SourceAlpha" result="effect2_dropShadow_400_1743" />
                        <feOffset dy="12" />
                        <feGaussianBlur stdDeviation="7" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.12 0" />
                        <feBlend mode="normal" in2="effect1_dropShadow_400_1743" result="effect2_dropShadow_400_1743" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_400_1743" result="shape" />
                      </filter>
                      <clipPath id="clip0_400_1743">
                        <rect width="400" height="400" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-7e6e4456 e-con-full e-flex e-con e-child" data-id="7e6e4456" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-element elementor-element-6f87da07 e-con-full e-flex e-con e-child" data-id="6f87da07" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-2411afbc elementor-widget elementor-widget-html" data-id="2411afbc" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                  <svg xmlns="http://www.w3.org/2000/svg" width="450" viewBox="0 0 400 400" fill="none">
                    <g clip-path="url(#clip0_389_46231)">
                      <g filter="url(#filter0_dd_389_46231)">
                        <path d="M6 86.7969C6 74.7588 15.7588 65 27.7969 65H364.203C376.241 65 386 74.7588 386 86.7969V349.53C386 361.568 376.241 371.327 364.203 371.327H27.7969C15.7588 371.327 6 361.568 6 349.53V86.7969Z" fill="white" />
                        <path d="M27.7969 65.5449H364.203C375.94 65.5449 385.455 75.0597 385.455 86.7969V349.529C385.455 361.266 375.94 370.781 364.203 370.781H27.7969C16.0597 370.781 6.54492 361.266 6.54492 349.529V86.7969C6.54494 75.0598 16.0598 65.5449 27.7969 65.5449Z" stroke="#ECEFF3" stroke-width="1.08984" />
                      </g>
                      <path d="M20 131C20 127.686 22.6863 125 26 125H365C368.314 125 371 127.686 371 131V165H20V131Z" fill="#F6F6F6" />
                      <path d="M32.99 148.5H28.93V141.36H32.99V142.43H30.21V144.25H32.81V145.32H30.21V147.42H32.99V148.5ZM40.5762 148.5H38.9862L35.6062 142.9H35.5662C35.5728 143.047 35.5795 143.203 35.5862 143.37C35.5995 143.53 35.6095 143.697 35.6162 143.87C35.6228 144.037 35.6295 144.207 35.6362 144.38C35.6428 144.553 35.6495 144.727 35.6562 144.9V148.5H34.5062V141.36H36.0862L39.4562 146.92H39.4862C39.4795 146.787 39.4728 146.643 39.4662 146.49C39.4595 146.33 39.4528 146.167 39.4462 146C39.4462 145.833 39.4428 145.663 39.4362 145.49C39.4295 145.317 39.4228 145.15 39.4162 144.99V141.36H40.5762V148.5ZM44.9959 148.5H43.7159V142.44H41.6659V141.36H47.0459V142.44H44.9959V148.5ZM50.559 148.5H47.559V147.77L48.419 147.45V142.42L47.559 142.09V141.36H50.559V142.09L49.699 142.42V147.45L50.559 147.77V148.5ZM54.4002 148.5H53.1202V142.44H51.0702V141.36H56.4502V142.44H54.4002V148.5ZM59.6233 144.51L61.2533 141.36H62.6333L60.2633 145.72V148.5H58.9833V145.77L56.6133 141.36H58.0033L59.6233 144.51ZM72.2266 148.5H70.6366L67.2566 142.9H67.2166C67.2232 143.047 67.2299 143.203 67.2366 143.37C67.2499 143.53 67.2599 143.697 67.2666 143.87C67.2732 144.037 67.2799 144.207 67.2866 144.38C67.2932 144.553 67.2999 144.727 67.3066 144.9V148.5H66.1566V141.36H67.7366L71.1066 146.92H71.1366C71.1299 146.787 71.1232 146.643 71.1166 146.49C71.1099 146.33 71.1032 146.167 71.0966 146C71.0966 145.833 71.0932 145.663 71.0866 145.49C71.0799 145.317 71.0732 145.15 71.0666 144.99V141.36H72.2266V148.5ZM78.4963 148.5L77.8463 146.61H75.1563L74.5163 148.5H73.1562L75.7763 141.33H77.2363L79.8563 148.5H78.4963ZM76.8963 143.67C76.8696 143.577 76.8296 143.45 76.7763 143.29C76.7229 143.13 76.6696 142.967 76.6163 142.8C76.5696 142.627 76.5329 142.483 76.5063 142.37C76.4729 142.503 76.4296 142.657 76.3763 142.83C76.3296 143.003 76.2829 143.167 76.2363 143.32C76.1963 143.473 76.1629 143.59 76.1363 143.67L75.5063 145.51H77.5163L76.8963 143.67ZM83.8652 148.5L81.9052 142.65H81.8652C81.8719 142.783 81.8819 142.973 81.8952 143.22C81.9086 143.46 81.9186 143.723 81.9252 144.01C81.9386 144.29 81.9452 144.553 81.9452 144.8V148.5H80.7952V141.36H82.5752L84.4552 146.97H84.4952L86.4552 141.36H88.2352V148.5H87.0152V144.74C87.0152 144.513 87.0186 144.267 87.0252 144C87.0386 143.727 87.0486 143.47 87.0552 143.23C87.0686 142.983 87.0786 142.793 87.0852 142.66H87.0452L85.0052 148.5H83.8652ZM94.1423 148.5H90.0823V141.36H94.1423V142.43H91.3623V144.25H93.9623V145.32H91.3623V147.42H94.1423V148.5Z" fill="#9E9E9E" />
                      <path d="M117.49 148.5H116.21V142.44H114.16V141.36H119.54V142.44H117.49V148.5ZM122.713 144.51L124.343 141.36H125.723L123.353 145.72V148.5H122.073V145.77L119.703 141.36H121.093L122.713 144.51ZM128.779 141.36C129.705 141.36 130.379 141.553 130.799 141.94C131.225 142.327 131.439 142.86 131.439 143.54C131.439 143.847 131.392 144.14 131.299 144.42C131.205 144.693 131.049 144.94 130.829 145.16C130.609 145.38 130.319 145.553 129.959 145.68C129.605 145.807 129.165 145.87 128.639 145.87H127.929V148.5H126.649V141.36H128.779ZM128.699 142.42H127.929V144.81H128.509C128.855 144.81 129.149 144.77 129.389 144.69C129.635 144.603 129.822 144.47 129.949 144.29C130.075 144.11 130.139 143.877 130.139 143.59C130.139 143.197 130.022 142.903 129.789 142.71C129.555 142.517 129.192 142.42 128.699 142.42ZM136.9 148.5H132.84V141.36H136.9V142.43H134.12V144.25H136.72V145.32H134.12V147.42H136.9V148.5Z" fill="#9E9E9E" />
                      <path d="M146 148.667L146 141.333M146 148.667L148.328 146.484M146 148.667L143.672 146.484" stroke="#9E9E9E" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M172.96 141.36C173.587 141.36 174.103 141.437 174.51 141.59C174.917 141.743 175.22 141.977 175.42 142.29C175.62 142.597 175.72 142.987 175.72 143.46C175.72 143.807 175.653 144.103 175.52 144.35C175.393 144.597 175.227 144.803 175.02 144.97C174.813 145.13 174.59 145.26 174.35 145.36L176.4 148.5H174.96L173.25 145.68H172.21V148.5H170.93V141.36H172.96ZM172.88 142.43H172.21V144.63H172.92C173.273 144.63 173.56 144.587 173.78 144.5C174 144.413 174.16 144.287 174.26 144.12C174.367 143.953 174.42 143.747 174.42 143.5C174.42 143.24 174.363 143.033 174.25 142.88C174.137 142.72 173.967 142.607 173.74 142.54C173.52 142.467 173.233 142.43 172.88 142.43ZM179.815 148.5H176.815V147.77L177.675 147.45V142.42L176.815 142.09V141.36H179.815V142.09L178.955 142.42V147.45L179.815 147.77V148.5ZM185.246 146.55C185.246 146.97 185.143 147.333 184.936 147.64C184.729 147.947 184.429 148.183 184.036 148.35C183.649 148.517 183.186 148.6 182.646 148.6C182.386 148.6 182.136 148.583 181.896 148.55C181.663 148.523 181.439 148.48 181.226 148.42C181.019 148.36 180.826 148.287 180.646 148.2V147C180.946 147.133 181.276 147.257 181.636 147.37C181.996 147.477 182.363 147.53 182.736 147.53C183.023 147.53 183.256 147.493 183.436 147.42C183.623 147.34 183.759 147.233 183.846 147.1C183.933 146.96 183.976 146.8 183.976 146.62C183.976 146.42 183.919 146.25 183.806 146.11C183.693 145.97 183.526 145.84 183.306 145.72C183.086 145.6 182.813 145.473 182.486 145.34C182.266 145.247 182.049 145.143 181.836 145.03C181.629 144.91 181.443 144.767 181.276 144.6C181.109 144.433 180.976 144.237 180.876 144.01C180.776 143.783 180.726 143.517 180.726 143.21C180.726 142.803 180.823 142.453 181.016 142.16C181.216 141.867 181.493 141.643 181.846 141.49C182.206 141.337 182.623 141.26 183.096 141.26C183.476 141.26 183.833 141.3 184.166 141.38C184.499 141.46 184.829 141.573 185.156 141.72L184.746 142.75C184.453 142.623 184.169 142.523 183.896 142.45C183.623 142.377 183.343 142.34 183.056 142.34C182.829 142.34 182.636 142.377 182.476 142.45C182.316 142.517 182.196 142.613 182.116 142.74C182.036 142.867 181.996 143.013 181.996 143.18C181.996 143.373 182.046 143.537 182.146 143.67C182.246 143.803 182.399 143.93 182.606 144.05C182.819 144.163 183.093 144.293 183.426 144.44C183.813 144.607 184.139 144.78 184.406 144.96C184.673 145.14 184.879 145.357 185.026 145.61C185.173 145.863 185.246 146.177 185.246 146.55ZM192.134 148.5H190.664L188.544 145.34L187.874 145.87V148.5H186.594V141.36H187.874V144.72C188.007 144.553 188.144 144.383 188.284 144.21C188.424 144.037 188.564 143.863 188.704 143.69L190.634 141.36H192.084L189.464 144.5L192.134 148.5ZM199.816 146.55C199.816 146.97 199.713 147.333 199.506 147.64C199.3 147.947 199 148.183 198.606 148.35C198.22 148.517 197.756 148.6 197.216 148.6C196.956 148.6 196.706 148.583 196.466 148.55C196.233 148.523 196.01 148.48 195.796 148.42C195.59 148.36 195.396 148.287 195.216 148.2V147C195.516 147.133 195.846 147.257 196.206 147.37C196.566 147.477 196.933 147.53 197.306 147.53C197.593 147.53 197.826 147.493 198.006 147.42C198.193 147.34 198.33 147.233 198.416 147.1C198.503 146.96 198.546 146.8 198.546 146.62C198.546 146.42 198.49 146.25 198.376 146.11C198.263 145.97 198.096 145.84 197.876 145.72C197.656 145.6 197.383 145.473 197.056 145.34C196.836 145.247 196.62 145.143 196.406 145.03C196.2 144.91 196.013 144.767 195.846 144.6C195.68 144.433 195.546 144.237 195.446 144.01C195.346 143.783 195.296 143.517 195.296 143.21C195.296 142.803 195.393 142.453 195.586 142.16C195.786 141.867 196.063 141.643 196.416 141.49C196.776 141.337 197.193 141.26 197.666 141.26C198.046 141.26 198.403 141.3 198.736 141.38C199.07 141.46 199.4 141.573 199.726 141.72L199.316 142.75C199.023 142.623 198.74 142.523 198.466 142.45C198.193 142.377 197.913 142.34 197.626 142.34C197.4 142.34 197.206 142.377 197.046 142.45C196.886 142.517 196.766 142.613 196.686 142.74C196.606 142.867 196.566 143.013 196.566 143.18C196.566 143.373 196.616 143.537 196.716 143.67C196.816 143.803 196.97 143.93 197.176 144.05C197.39 144.163 197.663 144.293 197.996 144.44C198.383 144.607 198.71 144.78 198.976 144.96C199.243 145.14 199.45 145.357 199.596 145.61C199.743 145.863 199.816 146.177 199.816 146.55ZM204.204 142.34C203.878 142.34 203.588 142.4 203.334 142.52C203.081 142.64 202.864 142.813 202.684 143.04C202.511 143.267 202.378 143.54 202.284 143.86C202.198 144.18 202.154 144.54 202.154 144.94C202.154 145.48 202.228 145.943 202.374 146.33C202.521 146.71 202.744 147.003 203.044 147.21C203.351 147.417 203.734 147.52 204.194 147.52C204.501 147.52 204.794 147.49 205.074 147.43C205.361 147.363 205.661 147.277 205.974 147.17V148.26C205.681 148.38 205.384 148.467 205.084 148.52C204.791 148.573 204.451 148.6 204.064 148.6C203.331 148.6 202.724 148.45 202.244 148.15C201.764 147.843 201.408 147.417 201.174 146.87C200.941 146.317 200.824 145.67 200.824 144.93C200.824 144.39 200.898 143.897 201.044 143.45C201.198 143.003 201.414 142.617 201.694 142.29C201.981 141.963 202.334 141.71 202.754 141.53C203.174 141.35 203.658 141.26 204.204 141.26C204.564 141.26 204.918 141.303 205.264 141.39C205.618 141.47 205.948 141.583 206.254 141.73L205.814 142.78C205.561 142.667 205.298 142.567 205.024 142.48C204.758 142.387 204.484 142.34 204.204 142.34ZM213.697 144.92C213.697 145.473 213.627 145.977 213.487 146.43C213.353 146.877 213.147 147.263 212.867 147.59C212.593 147.917 212.243 148.167 211.817 148.34C211.397 148.513 210.903 148.6 210.337 148.6C209.763 148.6 209.263 148.513 208.837 148.34C208.417 148.16 208.07 147.91 207.797 147.59C207.523 147.263 207.317 146.873 207.177 146.42C207.043 145.967 206.977 145.463 206.977 144.91C206.977 144.17 207.097 143.527 207.337 142.98C207.583 142.433 207.953 142.01 208.447 141.71C208.947 141.403 209.58 141.25 210.347 141.25C211.1 141.25 211.723 141.403 212.217 141.71C212.71 142.01 213.08 142.437 213.327 142.99C213.573 143.537 213.697 144.18 213.697 144.92ZM208.327 144.92C208.327 145.46 208.397 145.923 208.537 146.31C208.683 146.697 208.903 146.993 209.197 147.2C209.497 147.407 209.877 147.51 210.337 147.51C210.81 147.51 211.193 147.407 211.487 147.2C211.78 146.993 211.997 146.697 212.137 146.31C212.277 145.923 212.347 145.46 212.347 144.92C212.347 144.113 212.19 143.48 211.877 143.02C211.563 142.56 211.053 142.33 210.347 142.33C209.88 142.33 209.497 142.433 209.197 142.64C208.903 142.847 208.683 143.143 208.537 143.53C208.397 143.917 208.327 144.38 208.327 144.92ZM217.247 141.36C217.874 141.36 218.39 141.437 218.797 141.59C219.204 141.743 219.507 141.977 219.707 142.29C219.907 142.597 220.007 142.987 220.007 143.46C220.007 143.807 219.94 144.103 219.807 144.35C219.68 144.597 219.514 144.803 219.307 144.97C219.1 145.13 218.877 145.26 218.637 145.36L220.687 148.5H219.247L217.537 145.68H216.497V148.5H215.217V141.36H217.247ZM217.167 142.43H216.497V144.63H217.207C217.56 144.63 217.847 144.587 218.067 144.5C218.287 144.413 218.447 144.287 218.547 144.12C218.654 143.953 218.707 143.747 218.707 143.5C218.707 143.24 218.65 143.033 218.537 142.88C218.424 142.72 218.254 142.607 218.027 142.54C217.807 142.467 217.52 142.43 217.167 142.43ZM225.742 148.5H221.682V141.36H225.742V142.43H222.962V144.25H225.562V145.32H222.962V147.42H225.742V148.5Z" fill="#9E9E9E" />
                      <path d="M235 148.667L235 141.333M235 148.667L237.328 146.484M235 148.667L232.672 146.484" stroke="#9E9E9E" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M262.49 148.5H261.21V142.44H259.16V141.36H264.54V142.44H262.49V148.5ZM267.663 141.36C268.29 141.36 268.806 141.437 269.213 141.59C269.62 141.743 269.923 141.977 270.123 142.29C270.323 142.597 270.423 142.987 270.423 143.46C270.423 143.807 270.356 144.103 270.223 144.35C270.096 144.597 269.93 144.803 269.723 144.97C269.516 145.13 269.293 145.26 269.053 145.36L271.103 148.5H269.663L267.953 145.68H266.913V148.5H265.633V141.36H267.663ZM267.583 142.43H266.913V144.63H267.623C267.976 144.63 268.263 144.587 268.483 144.5C268.703 144.413 268.863 144.287 268.963 144.12C269.07 143.953 269.123 143.747 269.123 143.5C269.123 143.24 269.066 143.033 268.953 142.88C268.84 142.72 268.67 142.607 268.443 142.54C268.223 142.467 267.936 142.43 267.583 142.43ZM276.508 148.5L275.858 146.61H273.168L272.528 148.5H271.168L273.788 141.33H275.248L277.868 148.5H276.508ZM274.908 143.67C274.881 143.577 274.841 143.45 274.788 143.29C274.735 143.13 274.681 142.967 274.628 142.8C274.581 142.627 274.545 142.483 274.518 142.37C274.485 142.503 274.441 142.657 274.388 142.83C274.341 143.003 274.295 143.167 274.248 143.32C274.208 143.473 274.175 143.59 274.148 143.67L273.518 145.51H275.528L274.908 143.67ZM284.877 148.5H283.287L279.907 142.9H279.867C279.874 143.047 279.88 143.203 279.887 143.37C279.9 143.53 279.91 143.697 279.917 143.87C279.924 144.037 279.93 144.207 279.937 144.38C279.944 144.553 279.95 144.727 279.957 144.9V148.5H278.807V141.36H280.387L283.757 146.92H283.787C283.78 146.787 283.774 146.643 283.767 146.49C283.76 146.33 283.754 146.167 283.747 146C283.747 145.833 283.744 145.663 283.737 145.49C283.73 145.317 283.724 145.15 283.717 144.99V141.36H284.877V148.5ZM290.887 146.55C290.887 146.97 290.783 147.333 290.577 147.64C290.37 147.947 290.07 148.183 289.677 148.35C289.29 148.517 288.827 148.6 288.287 148.6C288.027 148.6 287.777 148.583 287.537 148.55C287.303 148.523 287.08 148.48 286.867 148.42C286.66 148.36 286.467 148.287 286.287 148.2V147C286.587 147.133 286.917 147.257 287.277 147.37C287.637 147.477 288.003 147.53 288.377 147.53C288.663 147.53 288.897 147.493 289.077 147.42C289.263 147.34 289.4 147.233 289.487 147.1C289.573 146.96 289.617 146.8 289.617 146.62C289.617 146.42 289.56 146.25 289.447 146.11C289.333 145.97 289.167 145.84 288.947 145.72C288.727 145.6 288.453 145.473 288.127 145.34C287.907 145.247 287.69 145.143 287.477 145.03C287.27 144.91 287.083 144.767 286.917 144.6C286.75 144.433 286.617 144.237 286.517 144.01C286.417 143.783 286.367 143.517 286.367 143.21C286.367 142.803 286.463 142.453 286.657 142.16C286.857 141.867 287.133 141.643 287.487 141.49C287.847 141.337 288.263 141.26 288.737 141.26C289.117 141.26 289.473 141.3 289.807 141.38C290.14 141.46 290.47 141.573 290.797 141.72L290.387 142.75C290.093 142.623 289.81 142.523 289.537 142.45C289.263 142.377 288.983 142.34 288.697 142.34C288.47 142.34 288.277 142.377 288.117 142.45C287.957 142.517 287.837 142.613 287.757 142.74C287.677 142.867 287.637 143.013 287.637 143.18C287.637 143.373 287.687 143.537 287.787 143.67C287.887 143.803 288.04 143.93 288.247 144.05C288.46 144.163 288.733 144.293 289.067 144.44C289.453 144.607 289.78 144.78 290.047 144.96C290.313 145.14 290.52 145.357 290.667 145.61C290.813 145.863 290.887 146.177 290.887 146.55ZM296.645 148.5L295.995 146.61H293.305L292.665 148.5H291.305L293.925 141.33H295.385L298.005 148.5H296.645ZM295.045 143.67C295.018 143.577 294.978 143.45 294.925 143.29C294.871 143.13 294.818 142.967 294.765 142.8C294.718 142.627 294.681 142.483 294.655 142.37C294.621 142.503 294.578 142.657 294.525 142.83C294.478 143.003 294.431 143.167 294.385 143.32C294.345 143.473 294.311 143.59 294.285 143.67L293.655 145.51H295.665L295.045 143.67ZM301.788 142.34C301.462 142.34 301.172 142.4 300.918 142.52C300.665 142.64 300.448 142.813 300.268 143.04C300.095 143.267 299.962 143.54 299.868 143.86C299.782 144.18 299.738 144.54 299.738 144.94C299.738 145.48 299.812 145.943 299.958 146.33C300.105 146.71 300.328 147.003 300.628 147.21C300.935 147.417 301.318 147.52 301.778 147.52C302.085 147.52 302.378 147.49 302.658 147.43C302.945 147.363 303.245 147.277 303.558 147.17V148.26C303.265 148.38 302.968 148.467 302.668 148.52C302.375 148.573 302.035 148.6 301.648 148.6C300.915 148.6 300.308 148.45 299.828 148.15C299.348 147.843 298.992 147.417 298.758 146.87C298.525 146.317 298.408 145.67 298.408 144.93C298.408 144.39 298.482 143.897 298.628 143.45C298.782 143.003 298.998 142.617 299.278 142.29C299.565 141.963 299.918 141.71 300.338 141.53C300.758 141.35 301.242 141.26 301.788 141.26C302.148 141.26 302.502 141.303 302.848 141.39C303.202 141.47 303.532 141.583 303.838 141.73L303.398 142.78C303.145 142.667 302.882 142.567 302.608 142.48C302.342 142.387 302.068 142.34 301.788 142.34ZM307.656 148.5H306.376V142.44H304.326V141.36H309.706V142.44H307.656V148.5ZM313.219 148.5H310.219V147.77L311.079 147.45V142.42L310.219 142.09V141.36H313.219V142.09L312.359 142.42V147.45L313.219 147.77V148.5ZM320.88 144.92C320.88 145.473 320.81 145.977 320.67 146.43C320.537 146.877 320.33 147.263 320.05 147.59C319.777 147.917 319.427 148.167 319 148.34C318.58 148.513 318.087 148.6 317.52 148.6C316.947 148.6 316.447 148.513 316.02 148.34C315.6 148.16 315.254 147.91 314.98 147.59C314.707 147.263 314.5 146.873 314.36 146.42C314.227 145.967 314.16 145.463 314.16 144.91C314.16 144.17 314.28 143.527 314.52 142.98C314.767 142.433 315.137 142.01 315.63 141.71C316.13 141.403 316.764 141.25 317.53 141.25C318.284 141.25 318.907 141.403 319.4 141.71C319.894 142.01 320.264 142.437 320.51 142.99C320.757 143.537 320.88 144.18 320.88 144.92ZM315.51 144.92C315.51 145.46 315.58 145.923 315.72 146.31C315.867 146.697 316.087 146.993 316.38 147.2C316.68 147.407 317.06 147.51 317.52 147.51C317.994 147.51 318.377 147.407 318.67 147.2C318.964 146.993 319.18 146.697 319.32 146.31C319.46 145.923 319.53 145.46 319.53 144.92C319.53 144.113 319.374 143.48 319.06 143.02C318.747 142.56 318.237 142.33 317.53 142.33C317.064 142.33 316.68 142.433 316.38 142.64C316.087 142.847 315.867 143.143 315.72 143.53C315.58 143.917 315.51 144.38 315.51 144.92ZM328.471 148.5H326.881L323.501 142.9H323.461C323.467 143.047 323.474 143.203 323.481 143.37C323.494 143.53 323.504 143.697 323.511 143.87C323.517 144.037 323.524 144.207 323.531 144.38C323.537 144.553 323.544 144.727 323.551 144.9V148.5H322.401V141.36H323.981L327.351 146.92H327.381C327.374 146.787 327.367 146.643 327.361 146.49C327.354 146.33 327.347 146.167 327.341 146C327.341 145.833 327.337 145.663 327.331 145.49C327.324 145.317 327.317 145.15 327.311 144.99V141.36H328.471V148.5ZM334.48 146.55C334.48 146.97 334.377 147.333 334.17 147.64C333.964 147.947 333.664 148.183 333.27 148.35C332.884 148.517 332.42 148.6 331.88 148.6C331.62 148.6 331.37 148.583 331.13 148.55C330.897 148.523 330.674 148.48 330.46 148.42C330.254 148.36 330.06 148.287 329.88 148.2V147C330.18 147.133 330.51 147.257 330.87 147.37C331.23 147.477 331.597 147.53 331.97 147.53C332.257 147.53 332.49 147.493 332.67 147.42C332.857 147.34 332.994 147.233 333.08 147.1C333.167 146.96 333.21 146.8 333.21 146.62C333.21 146.42 333.154 146.25 333.04 146.11C332.927 145.97 332.76 145.84 332.54 145.72C332.32 145.6 332.047 145.473 331.72 145.34C331.5 145.247 331.284 145.143 331.07 145.03C330.864 144.91 330.677 144.767 330.51 144.6C330.344 144.433 330.21 144.237 330.11 144.01C330.01 143.783 329.96 143.517 329.96 143.21C329.96 142.803 330.057 142.453 330.25 142.16C330.45 141.867 330.727 141.643 331.08 141.49C331.44 141.337 331.857 141.26 332.33 141.26C332.71 141.26 333.067 141.3 333.4 141.38C333.734 141.46 334.064 141.573 334.39 141.72L333.98 142.75C333.687 142.623 333.404 142.523 333.13 142.45C332.857 142.377 332.577 142.34 332.29 142.34C332.064 142.34 331.87 142.377 331.71 142.45C331.55 142.517 331.43 142.613 331.35 142.74C331.27 142.867 331.23 143.013 331.23 143.18C331.23 143.373 331.28 143.537 331.38 143.67C331.48 143.803 331.634 143.93 331.84 144.05C332.054 144.163 332.327 144.293 332.66 144.44C333.047 144.607 333.374 144.78 333.64 144.96C333.907 145.14 334.114 145.357 334.26 145.61C334.407 145.863 334.48 146.177 334.48 146.55Z" fill="#9E9E9E" />
                      <path d="M343 148.667L343 141.333M343 148.667L345.328 146.484M343 148.667L340.672 146.484" stroke="#9E9E9E" stroke-linecap="round" stroke-linejoin="round" />
                      <mask id="path-14-inside-1_389_46231" fill="white">
                        <path d="M20 165H371V213H20V165Z" />
                      </mask>
                      <path d="M371 213V212H20V213V214H371V213Z" fill="#F6F6F6" mask="url(#path-14-inside-1_389_46231)" />
                      <path d="M32.214 184.004C33.0447 184.004 33.74 184.083 34.3 184.242C34.8693 184.401 35.294 184.662 35.574 185.026C35.8633 185.39 36.008 185.875 36.008 186.482C36.008 186.874 35.9333 187.224 35.784 187.532C35.644 187.831 35.4293 188.083 35.14 188.288C34.86 188.484 34.5147 188.619 34.104 188.694V188.764C34.524 188.829 34.902 188.951 35.238 189.128C35.5833 189.305 35.854 189.557 36.05 189.884C36.246 190.211 36.344 190.635 36.344 191.158C36.344 191.765 36.204 192.283 35.924 192.712C35.644 193.132 35.2427 193.454 34.72 193.678C34.2067 193.893 33.5907 194 32.872 194H29.358V184.004H32.214ZM32.466 188.26C33.3247 188.26 33.9127 188.125 34.23 187.854C34.5473 187.574 34.706 187.163 34.706 186.622C34.706 186.071 34.51 185.679 34.118 185.446C33.7353 185.203 33.1193 185.082 32.27 185.082H30.618V188.26H32.466ZM30.618 189.31V192.936H32.634C33.5207 192.936 34.1367 192.763 34.482 192.418C34.8273 192.073 35 191.62 35 191.06C35 190.705 34.9207 190.397 34.762 190.136C34.6127 189.875 34.356 189.674 33.992 189.534C33.6373 189.385 33.152 189.31 32.536 189.31H30.618ZM39.5275 186.496V194H38.2955V186.496H39.5275ZM38.9255 183.682C39.1121 183.682 39.2755 183.747 39.4155 183.878C39.5648 183.999 39.6395 184.195 39.6395 184.466C39.6395 184.727 39.5648 184.923 39.4155 185.054C39.2755 185.185 39.1121 185.25 38.9255 185.25C38.7201 185.25 38.5475 185.185 38.4075 185.054C38.2675 184.923 38.1975 184.727 38.1975 184.466C38.1975 184.195 38.2675 183.999 38.4075 183.878C38.5475 183.747 38.7201 183.682 38.9255 183.682ZM45.5168 186.356C46.4128 186.356 47.0895 186.575 47.5468 187.014C48.0042 187.443 48.2328 188.143 48.2328 189.114V194H47.0148V189.198C47.0148 188.591 46.8795 188.139 46.6088 187.84C46.3382 187.541 45.9135 187.392 45.3348 187.392C44.5042 187.392 43.9302 187.625 43.6128 188.092C43.2955 188.559 43.1368 189.231 43.1368 190.108V194H41.9048V186.496H42.8988L43.0808 187.518H43.1508C43.3188 187.257 43.5242 187.042 43.7668 186.874C44.0188 186.697 44.2942 186.566 44.5928 186.482C44.8915 186.398 45.1995 186.356 45.5168 186.356ZM53.4011 186.37C54.3158 186.37 54.9925 186.571 55.4311 186.972C55.8698 187.373 56.0891 188.013 56.0891 188.89V194H55.1931L54.9551 192.936H54.8991C54.6845 193.207 54.4605 193.435 54.2271 193.622C54.0031 193.799 53.7418 193.93 53.4431 194.014C53.1538 194.098 52.7991 194.14 52.3791 194.14C51.9311 194.14 51.5251 194.061 51.1611 193.902C50.8065 193.743 50.5265 193.501 50.3211 193.174C50.1158 192.838 50.0131 192.418 50.0131 191.914C50.0131 191.167 50.3071 190.593 50.8951 190.192C51.4831 189.781 52.3885 189.557 53.6111 189.52L54.8851 189.478V189.03C54.8851 188.405 54.7498 187.971 54.4791 187.728C54.2085 187.485 53.8258 187.364 53.3311 187.364C52.9391 187.364 52.5658 187.425 52.2111 187.546C51.8565 187.658 51.5251 187.789 51.2171 187.938L50.8391 187.014C51.1658 186.837 51.5531 186.687 52.0011 186.566C52.4491 186.435 52.9158 186.37 53.4011 186.37ZM53.7651 190.374C52.8318 190.411 52.1831 190.561 51.8191 190.822C51.4645 191.083 51.2871 191.452 51.2871 191.928C51.2871 192.348 51.4131 192.656 51.6651 192.852C51.9265 193.048 52.2578 193.146 52.6591 193.146C53.2938 193.146 53.8211 192.973 54.2411 192.628C54.6611 192.273 54.8711 191.732 54.8711 191.004V190.332L53.7651 190.374ZM62.0188 186.356C62.9148 186.356 63.5915 186.575 64.0488 187.014C64.5061 187.443 64.7348 188.143 64.7348 189.114V194H63.5168V189.198C63.5168 188.591 63.3815 188.139 63.1108 187.84C62.8401 187.541 62.4155 187.392 61.8368 187.392C61.0061 187.392 60.4321 187.625 60.1148 188.092C59.7975 188.559 59.6388 189.231 59.6388 190.108V194H58.4068V186.496H59.4008L59.5828 187.518H59.6528C59.8208 187.257 60.0261 187.042 60.2688 186.874C60.5208 186.697 60.7961 186.566 61.0948 186.482C61.3935 186.398 61.7015 186.356 62.0188 186.356ZM70.0711 194.14C69.4084 194.14 68.8158 194.005 68.2931 193.734C67.7798 193.463 67.3738 193.043 67.0751 192.474C66.7858 191.905 66.6411 191.177 66.6411 190.29C66.6411 189.366 66.7951 188.615 67.1031 188.036C67.4111 187.457 67.8264 187.033 68.3491 186.762C68.8811 186.491 69.4831 186.356 70.1551 186.356C70.5378 186.356 70.9064 186.398 71.2611 186.482C71.6158 186.557 71.9051 186.65 72.1291 186.762L71.7511 187.784C71.5271 187.7 71.2658 187.621 70.9671 187.546C70.6684 187.471 70.3884 187.434 70.1271 187.434C69.6231 187.434 69.2078 187.541 68.8811 187.756C68.5544 187.971 68.3118 188.288 68.1531 188.708C67.9944 189.128 67.9151 189.651 67.9151 190.276C67.9151 190.873 67.9944 191.382 68.1531 191.802C68.3118 192.222 68.5498 192.539 68.8671 192.754C69.1844 192.969 69.5811 193.076 70.0571 193.076C70.4678 193.076 70.8271 193.034 71.1351 192.95C71.4524 192.866 71.7418 192.763 72.0031 192.642V193.734C71.7511 193.865 71.4711 193.963 71.1631 194.028C70.8644 194.103 70.5004 194.14 70.0711 194.14ZM76.6857 186.356C77.3297 186.356 77.8803 186.496 78.3377 186.776C78.8043 187.056 79.159 187.453 79.4017 187.966C79.6537 188.47 79.7797 189.063 79.7797 189.744V190.486H74.6417C74.6603 191.335 74.875 191.984 75.2857 192.432C75.7057 192.871 76.289 193.09 77.0357 193.09C77.5117 193.09 77.9317 193.048 78.2957 192.964C78.669 192.871 79.0517 192.74 79.4437 192.572V193.65C79.061 193.818 78.683 193.939 78.3097 194.014C77.9363 194.098 77.493 194.14 76.9797 194.14C76.2703 194.14 75.6403 193.995 75.0897 193.706C74.5483 193.417 74.1237 192.987 73.8157 192.418C73.517 191.839 73.3677 191.135 73.3677 190.304C73.3677 189.483 73.503 188.778 73.7737 188.19C74.0537 187.602 74.441 187.149 74.9357 186.832C75.4397 186.515 76.023 186.356 76.6857 186.356ZM76.6717 187.364C76.0837 187.364 75.617 187.555 75.2717 187.938C74.9357 188.311 74.735 188.834 74.6697 189.506H78.4917C78.4917 189.077 78.4263 188.703 78.2957 188.386C78.165 188.069 77.9643 187.821 77.6937 187.644C77.4323 187.457 77.0917 187.364 76.6717 187.364Z" fill="#181818" />
                      <rect x="122.6" y="177.6" width="22.8" height="22.8" rx="11.4" stroke="#48C695" stroke-width="1.2" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M128.48 185.16C128.082 185.16 127.76 185.482 127.76 185.88V193.08C127.76 193.478 128.082 193.8 128.48 193.8H134.488C134.366 193.422 134.3 193.019 134.3 192.6C134.3 190.446 136.046 188.7 138.2 188.7C138.948 188.7 139.646 188.91 140.24 189.275V185.88C140.24 185.482 139.918 185.16 139.52 185.16H128.48ZM129.385 187.057C129.292 187.129 129.292 187.271 129.385 187.343L130.26 188.016C130.378 188.107 130.55 188.023 130.55 187.874V187.65H133.4C133.648 187.65 133.85 187.449 133.85 187.2C133.85 186.951 133.648 186.75 133.4 186.75H130.55V186.527C130.55 186.377 130.378 186.293 130.26 186.384L129.385 187.057ZM133.815 189.457C133.908 189.529 133.908 189.671 133.815 189.743L132.94 190.416C132.821 190.507 132.65 190.423 132.65 190.273V190.05H129.8C129.551 190.05 129.35 189.848 129.35 189.6C129.35 189.351 129.551 189.15 129.8 189.15H132.65V188.926C132.65 188.777 132.821 188.693 132.94 188.784L133.815 189.457Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M138.2 195.6C139.857 195.6 141.2 194.257 141.2 192.6C141.2 190.943 139.857 189.6 138.2 189.6C136.543 189.6 135.2 190.943 135.2 192.6C135.2 194.257 136.543 195.6 138.2 195.6ZM137.318 192.179C137.142 192.003 136.857 192.003 136.682 192.179C136.506 192.355 136.506 192.64 136.682 192.815L137.53 193.664C137.706 193.84 137.991 193.84 138.167 193.664L139.864 191.967C140.039 191.791 140.039 191.506 139.864 191.33C139.688 191.155 139.403 191.155 139.227 191.33L137.848 192.709L137.318 192.179Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M182.545 182.667L177.092 189.601C177.042 189.665 177.011 189.741 177.002 189.822C176.994 189.903 177.008 189.984 177.044 190.057C177.08 190.13 177.136 190.191 177.206 190.234C177.275 190.277 177.356 190.3 177.438 190.3H181.362L180.154 195.08C180.141 195.13 180.14 195.182 180.151 195.232C180.162 195.282 180.184 195.33 180.216 195.37C180.248 195.411 180.289 195.443 180.336 195.466C180.382 195.488 180.434 195.5 180.486 195.5H180.719C180.783 195.5 180.847 195.486 180.905 195.459C180.963 195.432 181.014 195.393 181.055 195.344L186.898 188.411C186.952 188.347 186.986 188.27 186.996 188.189C187.007 188.107 186.994 188.024 186.958 187.949C186.923 187.875 186.867 187.812 186.796 187.767C186.726 187.723 186.644 187.7 186.561 187.7H182.677L183.481 182.927C183.49 182.875 183.487 182.821 183.473 182.769C183.459 182.718 183.433 182.67 183.398 182.63C183.363 182.589 183.32 182.557 183.271 182.534C183.222 182.512 183.169 182.5 183.115 182.5H182.892C182.825 182.5 182.759 182.515 182.699 182.544C182.639 182.573 182.586 182.615 182.545 182.667Z" fill="#48C695" />
                      <path d="M201.42 188.988C201.42 189.8 201.359 190.523 201.238 191.158C201.117 191.793 200.916 192.334 200.636 192.782C200.365 193.221 200.011 193.557 199.572 193.79C199.143 194.023 198.615 194.14 197.99 194.14C197.206 194.14 196.562 193.935 196.058 193.524C195.554 193.113 195.181 192.525 194.938 191.76C194.695 190.985 194.574 190.061 194.574 188.988C194.574 187.915 194.686 186.995 194.91 186.23C195.134 185.465 195.493 184.877 195.988 184.466C196.492 184.055 197.159 183.85 197.99 183.85C198.774 183.85 199.418 184.055 199.922 184.466C200.426 184.867 200.799 185.455 201.042 186.23C201.294 186.995 201.42 187.915 201.42 188.988ZM196.352 189.002C196.352 189.814 196.403 190.495 196.506 191.046C196.609 191.587 196.777 191.998 197.01 192.278C197.253 192.549 197.579 192.684 197.99 192.684C198.401 192.684 198.723 192.549 198.956 192.278C199.199 192.007 199.371 191.597 199.474 191.046C199.586 190.495 199.642 189.814 199.642 189.002C199.642 188.181 199.586 187.499 199.474 186.958C199.371 186.407 199.199 185.997 198.956 185.726C198.723 185.446 198.401 185.306 197.99 185.306C197.579 185.306 197.253 185.446 197.01 185.726C196.777 185.997 196.609 186.403 196.506 186.944C196.403 187.485 196.352 188.171 196.352 189.002ZM204.77 183.864C205.526 183.864 206.095 184.139 206.478 184.69C206.87 185.231 207.066 185.997 207.066 186.986C207.066 187.975 206.879 188.75 206.506 189.31C206.142 189.861 205.563 190.136 204.77 190.136C204.294 190.136 203.888 190.01 203.552 189.758C203.216 189.506 202.964 189.147 202.796 188.68C202.628 188.204 202.544 187.639 202.544 186.986C202.544 185.997 202.721 185.231 203.076 184.69C203.43 184.139 203.995 183.864 204.77 183.864ZM204.784 185.082C204.513 185.082 204.312 185.241 204.182 185.558C204.06 185.875 204 186.351 204 186.986C204 187.63 204.06 188.115 204.182 188.442C204.312 188.759 204.513 188.918 204.784 188.918C205.064 188.918 205.269 188.759 205.4 188.442C205.53 188.115 205.596 187.635 205.596 187C205.596 186.356 205.53 185.875 205.4 185.558C205.269 185.241 205.064 185.082 204.784 185.082ZM211.616 184.004L206.072 194H204.644L210.188 184.004H211.616ZM211.448 187.854C211.942 187.854 212.358 187.98 212.694 188.232C213.03 188.475 213.286 188.829 213.464 189.296C213.641 189.753 213.73 190.313 213.73 190.976C213.73 191.965 213.543 192.74 213.17 193.3C212.806 193.851 212.227 194.126 211.434 194.126C210.958 194.126 210.552 194 210.216 193.748C209.88 193.496 209.628 193.137 209.46 192.67C209.292 192.194 209.208 191.629 209.208 190.976C209.208 189.987 209.385 189.221 209.74 188.68C210.104 188.129 210.673 187.854 211.448 187.854ZM211.448 189.086C211.177 189.086 210.976 189.245 210.846 189.562C210.724 189.87 210.664 190.346 210.664 190.99C210.664 191.634 210.724 192.119 210.846 192.446C210.976 192.763 211.177 192.922 211.448 192.922C211.728 192.922 211.933 192.763 212.064 192.446C212.204 192.129 212.274 191.643 212.274 190.99C212.274 190.346 212.204 189.87 212.064 189.562C211.933 189.245 211.728 189.086 211.448 189.086Z" fill="#181818" />
                      <path d="M260.75 194V192.838H263.088V186.104C262.304 186.65 261.408 186.762 260.47 186.79V185.698C261.674 185.656 262.514 185.292 263.144 184.48H264.32V192.838H266.658V194H260.75ZM269.774 194C269.914 190.738 271.216 187.91 273.568 185.656H268.234V184.48H274.996V185.698C272.518 188.078 271.23 190.724 271.09 194H269.774ZM280.184 194.168C278.056 194.168 276.852 193.062 276.852 190.934V187.56C276.852 185.446 278.028 184.312 280.212 184.312C282.172 184.312 283.264 185.208 283.334 186.888H282.13C282.046 185.922 281.402 185.432 280.226 185.432C278.784 185.432 278.084 186.16 278.084 187.63V188.974C278.672 188.288 279.498 187.952 280.548 187.952C282.396 187.952 283.46 189.002 283.46 190.99C283.46 193.034 282.34 194.168 280.184 194.168ZM280.184 193.048C281.556 193.048 282.214 192.334 282.214 191.018C282.214 189.744 281.584 189.072 280.324 189.072C279.246 189.072 278.49 189.576 278.084 190.584V190.906C278.084 192.348 278.812 193.048 280.184 193.048ZM285.372 195.876V195.092C285.764 195.078 286.058 194.77 286.058 194.238V194H285.498V192.572H286.926V193.93C286.926 195.176 286.408 195.848 285.372 195.876ZM292.222 194.168C290.262 194.168 289.17 193.272 289.1 191.592H290.304C290.388 192.558 291.032 193.048 292.208 193.048C293.65 193.048 294.35 192.32 294.35 190.85V189.506C293.762 190.192 292.936 190.528 291.886 190.528C290.038 190.528 288.974 189.478 288.974 187.49C288.974 185.446 290.094 184.312 292.25 184.312C294.378 184.312 295.582 185.418 295.582 187.546V190.92C295.582 193.034 294.406 194.168 292.222 194.168ZM292.11 189.408C293.188 189.408 293.944 188.904 294.35 187.896V187.574C294.35 186.132 293.622 185.432 292.25 185.432C290.878 185.432 290.22 186.146 290.22 187.462C290.22 188.736 290.85 189.408 292.11 189.408ZM300.644 194.168C298.684 194.168 297.592 193.272 297.522 191.592H298.726C298.81 192.558 299.454 193.048 300.63 193.048C302.072 193.048 302.772 192.32 302.772 190.85V189.506C302.184 190.192 301.358 190.528 300.308 190.528C298.46 190.528 297.396 189.478 297.396 187.49C297.396 185.446 298.516 184.312 300.672 184.312C302.8 184.312 304.004 185.418 304.004 187.546V190.92C304.004 193.034 302.828 194.168 300.644 194.168ZM300.532 189.408C301.61 189.408 302.366 188.904 302.772 187.896V187.574C302.772 186.132 302.044 185.432 300.672 185.432C299.3 185.432 298.642 186.146 298.642 187.462C298.642 188.736 299.272 189.408 300.532 189.408ZM309.066 194.168C307.106 194.168 306.014 193.272 305.944 191.592H307.148C307.232 192.558 307.876 193.048 309.052 193.048C310.494 193.048 311.194 192.32 311.194 190.85V189.506C310.606 190.192 309.78 190.528 308.73 190.528C306.882 190.528 305.818 189.478 305.818 187.49C305.818 185.446 306.938 184.312 309.094 184.312C311.222 184.312 312.426 185.418 312.426 187.546V190.92C312.426 193.034 311.25 194.168 309.066 194.168ZM308.954 189.408C310.032 189.408 310.788 188.904 311.194 187.896V187.574C311.194 186.132 310.466 185.432 309.094 185.432C307.722 185.432 307.064 186.146 307.064 187.462C307.064 188.736 307.694 189.408 308.954 189.408ZM314.534 195.876V195.092C314.926 195.078 315.22 194.77 315.22 194.238V194H314.66V192.572H316.088V193.93C316.088 195.176 315.57 195.848 314.534 195.876ZM321.552 194.168C319.438 194.168 318.276 193.174 318.248 191.536H319.452C319.494 192.488 320.264 193.048 321.538 193.048C322.952 193.048 323.736 192.362 323.736 190.976C323.736 189.618 322.98 188.904 321.636 188.904C320.866 188.904 320.25 189.142 319.69 189.632H318.556L318.878 184.48H324.534V185.642H319.984L319.802 188.456C320.362 188.008 321.062 187.784 321.916 187.784C323.848 187.784 324.968 188.904 324.968 190.948C324.968 193.104 323.736 194.168 321.552 194.168ZM326.684 194V193.286C326.684 191.522 327.524 190.472 329.75 189.45C331.43 188.68 332.018 188.05 332.018 187.056C332.018 186.062 331.388 185.432 330.072 185.432C328.742 185.432 328.028 186.062 328.028 187.336V187.532H326.824V187.21C326.824 185.334 328.014 184.312 330.086 184.312C332.158 184.312 333.25 185.362 333.25 187.028C333.25 188.54 332.452 189.464 330.338 190.416C328.588 191.2 327.958 191.816 327.902 192.838H333.222V194H326.684ZM338.424 194.168C336.24 194.168 335.078 193.23 335.078 191.48V191.13H336.282V191.312C336.282 192.46 336.996 193.048 338.424 193.048C339.782 193.048 340.538 192.516 340.538 191.354C340.538 190.262 339.866 189.702 338.396 189.702H337.346V188.582H338.41C339.656 188.582 340.314 188.064 340.314 187.042C340.314 185.992 339.628 185.432 338.396 185.432C337.108 185.432 336.408 186.048 336.408 187.154V187.28H335.218V187.07C335.218 185.32 336.394 184.312 338.438 184.312C340.398 184.312 341.532 185.25 341.532 186.93C341.532 187.966 341.098 188.68 340.244 189.044V189.072C341.28 189.422 341.77 190.192 341.77 191.396C341.77 193.258 340.58 194.168 338.424 194.168Z" fill="#181818" />
                      <mask id="path-24-inside-2_389_46231" fill="white">
                        <path d="M20 213H371V261H20V213Z" />
                      </mask>
                      <path d="M371 261V260H20V261V262H371V261Z" fill="#F6F6F6" mask="url(#path-24-inside-2_389_46231)" />
                      <path d="M35.322 236.988C35.322 237.8 35.2613 238.523 35.14 239.158C35.0187 239.793 34.8227 240.334 34.552 240.782C34.2907 241.221 33.9453 241.557 33.516 241.79C33.096 242.023 32.5873 242.14 31.99 242.14C31.2433 242.14 30.6227 241.935 30.128 241.524C29.6427 241.113 29.2787 240.525 29.036 239.76C28.8027 238.985 28.686 238.061 28.686 236.988C28.686 235.905 28.7933 234.981 29.008 234.216C29.232 233.451 29.5867 232.867 30.072 232.466C30.5573 232.055 31.1967 231.85 31.99 231.85C32.7367 231.85 33.3573 232.055 33.852 232.466C34.3467 232.867 34.7153 233.451 34.958 234.216C35.2007 234.981 35.322 235.905 35.322 236.988ZM29.918 236.988C29.918 237.903 29.9833 238.663 30.114 239.27C30.254 239.877 30.4733 240.334 30.772 240.642C31.08 240.941 31.486 241.09 31.99 241.09C32.494 241.09 32.8953 240.941 33.194 240.642C33.502 240.343 33.726 239.891 33.866 239.284C34.006 238.668 34.076 237.903 34.076 236.988C34.076 236.073 34.006 235.317 33.866 234.72C33.726 234.113 33.502 233.661 33.194 233.362C32.8953 233.054 32.494 232.9 31.99 232.9C31.486 232.9 31.08 233.054 30.772 233.362C30.4733 233.661 30.254 234.113 30.114 234.72C29.9833 235.317 29.918 236.073 29.918 236.988ZM38.9797 238.164L36.3897 234.496H37.7897L39.7217 237.324L41.6397 234.496H43.0257L40.4357 238.164L43.1657 242H41.7657L39.7217 239.004L37.6497 242H36.2637L38.9797 238.164ZM47.4259 232.004C48.7325 232.004 49.6845 232.261 50.2819 232.774C50.8792 233.287 51.1779 234.011 51.1779 234.944C51.1779 235.355 51.1079 235.751 50.9679 236.134C50.8372 236.507 50.6179 236.843 50.3099 237.142C50.0019 237.441 49.5912 237.679 49.0779 237.856C48.5645 238.024 47.9345 238.108 47.1879 238.108H46.0399V242H44.7799V232.004H47.4259ZM47.3139 233.082H46.0399V237.03H47.0479C47.6825 237.03 48.2099 236.965 48.6299 236.834C49.0499 236.694 49.3625 236.475 49.5679 236.176C49.7732 235.877 49.8759 235.485 49.8759 235C49.8759 234.356 49.6705 233.875 49.2599 233.558C48.8492 233.241 48.2005 233.082 47.3139 233.082ZM56.5884 234.356C56.7284 234.356 56.8778 234.365 57.0364 234.384C57.2044 234.393 57.3491 234.412 57.4704 234.44L57.3164 235.574C57.1951 235.546 57.0598 235.523 56.9104 235.504C56.7704 235.485 56.6351 235.476 56.5044 235.476C56.2151 235.476 55.9398 235.537 55.6784 235.658C55.4171 235.779 55.1838 235.952 54.9784 236.176C54.7731 236.391 54.6098 236.652 54.4884 236.96C54.3764 237.268 54.3204 237.613 54.3204 237.996V242H53.0884V234.496H54.0964L54.2364 235.868H54.2924C54.4511 235.588 54.6424 235.336 54.8664 235.112C55.0904 234.879 55.3471 234.697 55.6364 234.566C55.9258 234.426 56.2431 234.356 56.5884 234.356ZM65.1222 238.234C65.1222 238.859 65.0382 239.415 64.8702 239.9C64.7115 240.376 64.4782 240.782 64.1702 241.118C63.8715 241.454 63.5029 241.711 63.0642 241.888C62.6349 242.056 62.1542 242.14 61.6222 242.14C61.1275 242.14 60.6702 242.056 60.2502 241.888C59.8302 241.711 59.4662 241.454 59.1582 241.118C58.8502 240.782 58.6075 240.376 58.4302 239.9C58.2622 239.415 58.1782 238.859 58.1782 238.234C58.1782 237.403 58.3182 236.703 58.5982 236.134C58.8782 235.555 59.2795 235.117 59.8022 234.818C60.3249 234.51 60.9455 234.356 61.6642 234.356C62.3455 234.356 62.9429 234.51 63.4562 234.818C63.9789 235.117 64.3849 235.555 64.6742 236.134C64.9729 236.703 65.1222 237.403 65.1222 238.234ZM59.4522 238.234C59.4522 238.822 59.5269 239.335 59.6762 239.774C59.8349 240.203 60.0775 240.535 60.4042 240.768C60.7309 241.001 61.1462 241.118 61.6502 241.118C62.1542 241.118 62.5695 241.001 62.8962 240.768C63.2229 240.535 63.4609 240.203 63.6102 239.774C63.7689 239.335 63.8482 238.822 63.8482 238.234C63.8482 237.637 63.7689 237.128 63.6102 236.708C63.4515 236.288 63.2089 235.966 62.8822 235.742C62.5649 235.509 62.1495 235.392 61.6362 235.392C60.8709 235.392 60.3155 235.644 59.9702 236.148C59.6249 236.652 59.4522 237.347 59.4522 238.234ZM69.5808 241.132C69.7674 241.132 69.9588 241.118 70.1548 241.09C70.3508 241.053 70.5094 241.015 70.6308 240.978V241.916C70.5001 241.981 70.3134 242.033 70.0708 242.07C69.8281 242.117 69.5948 242.14 69.3708 242.14C68.9788 242.14 68.6148 242.075 68.2788 241.944C67.9521 241.804 67.6861 241.566 67.4808 241.23C67.2754 240.894 67.1728 240.423 67.1728 239.816V235.448H66.1088V234.86L67.1868 234.37L67.6768 232.774H68.4048V234.496H70.5748V235.448H68.4048V239.788C68.4048 240.245 68.5121 240.586 68.7268 240.81C68.9508 241.025 69.2354 241.132 69.5808 241.132ZM78.6574 238.234C78.6574 238.859 78.5734 239.415 78.4054 239.9C78.2467 240.376 78.0134 240.782 77.7054 241.118C77.4067 241.454 77.038 241.711 76.5994 241.888C76.17 242.056 75.6894 242.14 75.1574 242.14C74.6627 242.14 74.2054 242.056 73.7854 241.888C73.3654 241.711 73.0014 241.454 72.6934 241.118C72.3854 240.782 72.1427 240.376 71.9654 239.9C71.7974 239.415 71.7134 238.859 71.7134 238.234C71.7134 237.403 71.8534 236.703 72.1334 236.134C72.4134 235.555 72.8147 235.117 73.3374 234.818C73.86 234.51 74.4807 234.356 75.1994 234.356C75.8807 234.356 76.478 234.51 76.9914 234.818C77.514 235.117 77.92 235.555 78.2094 236.134C78.508 236.703 78.6574 237.403 78.6574 238.234ZM72.9874 238.234C72.9874 238.822 73.062 239.335 73.2114 239.774C73.37 240.203 73.6127 240.535 73.9394 240.768C74.266 241.001 74.6814 241.118 75.1854 241.118C75.6894 241.118 76.1047 241.001 76.4314 240.768C76.758 240.535 76.996 240.203 77.1454 239.774C77.304 239.335 77.3834 238.822 77.3834 238.234C77.3834 237.637 77.304 237.128 77.1454 236.708C76.9867 236.288 76.744 235.966 76.4174 235.742C76.1 235.509 75.6847 235.392 75.1714 235.392C74.406 235.392 73.8507 235.644 73.5054 236.148C73.16 236.652 72.9874 237.347 72.9874 238.234ZM83.6199 242.14C82.9573 242.14 82.3646 242.005 81.8419 241.734C81.3286 241.463 80.9226 241.043 80.6239 240.474C80.3346 239.905 80.1899 239.177 80.1899 238.29C80.1899 237.366 80.3439 236.615 80.6519 236.036C80.9599 235.457 81.3753 235.033 81.8979 234.762C82.4299 234.491 83.0319 234.356 83.7039 234.356C84.0866 234.356 84.4553 234.398 84.8099 234.482C85.1646 234.557 85.4539 234.65 85.6779 234.762L85.2999 235.784C85.0759 235.7 84.8146 235.621 84.5159 235.546C84.2173 235.471 83.9373 235.434 83.6759 235.434C83.1719 235.434 82.7566 235.541 82.4299 235.756C82.1033 235.971 81.8606 236.288 81.7019 236.708C81.5433 237.128 81.4639 237.651 81.4639 238.276C81.4639 238.873 81.5433 239.382 81.7019 239.802C81.8606 240.222 82.0986 240.539 82.4159 240.754C82.7333 240.969 83.1299 241.076 83.6059 241.076C84.0166 241.076 84.3759 241.034 84.6839 240.95C85.0013 240.866 85.2906 240.763 85.5519 240.642V241.734C85.2999 241.865 85.0199 241.963 84.7119 242.028C84.4133 242.103 84.0493 242.14 83.6199 242.14ZM93.8605 238.234C93.8605 238.859 93.7765 239.415 93.6085 239.9C93.4498 240.376 93.2165 240.782 92.9085 241.118C92.6098 241.454 92.2412 241.711 91.8025 241.888C91.3732 242.056 90.8925 242.14 90.3605 242.14C89.8658 242.14 89.4085 242.056 88.9885 241.888C88.5685 241.711 88.2045 241.454 87.8965 241.118C87.5885 240.782 87.3458 240.376 87.1685 239.9C87.0005 239.415 86.9165 238.859 86.9165 238.234C86.9165 237.403 87.0565 236.703 87.3365 236.134C87.6165 235.555 88.0178 235.117 88.5405 234.818C89.0632 234.51 89.6838 234.356 90.4025 234.356C91.0838 234.356 91.6812 234.51 92.1945 234.818C92.7172 235.117 93.1232 235.555 93.4125 236.134C93.7112 236.703 93.8605 237.403 93.8605 238.234ZM88.1905 238.234C88.1905 238.822 88.2652 239.335 88.4145 239.774C88.5732 240.203 88.8158 240.535 89.1425 240.768C89.4692 241.001 89.8845 241.118 90.3885 241.118C90.8925 241.118 91.3078 241.001 91.6345 240.768C91.9612 240.535 92.1992 240.203 92.3485 239.774C92.5072 239.335 92.5865 238.822 92.5865 238.234C92.5865 237.637 92.5072 237.128 92.3485 236.708C92.1898 236.288 91.9472 235.966 91.6205 235.742C91.3032 235.509 90.8878 235.392 90.3745 235.392C89.6092 235.392 89.0538 235.644 88.7085 236.148C88.3632 236.652 88.1905 237.347 88.1905 238.234ZM97.045 242H95.813V231.36H97.045V242Z" fill="#181818" />
                      <rect x="122.6" y="225.6" width="22.8" height="22.8" rx="11.4" stroke="#FFCE00" stroke-width="1.2" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M127.76 233.88C127.76 233.482 128.082 233.16 128.48 233.16H139.52C139.918 233.16 140.24 233.482 140.24 233.88V236.974C139.795 236.797 139.309 236.7 138.8 236.7C136.646 236.7 134.9 238.446 134.9 240.6C134.9 241.019 134.966 241.422 135.088 241.8H128.48C128.082 241.8 127.76 241.478 127.76 241.08V233.88ZM131.535 237.24H133.36V236.722H132.194C132.219 236.617 132.323 236.549 132.6 236.426C133.133 236.192 133.36 235.919 133.36 235.505C133.36 235.022 133.047 234.749 132.464 234.749C131.884 234.749 131.578 235.019 131.578 235.541V235.67H132.19V235.595C132.19 235.368 132.273 235.264 132.453 235.264C132.633 235.264 132.719 235.364 132.719 235.516C132.719 235.699 132.611 235.814 132.269 235.973C131.733 236.221 131.535 236.491 131.535 236.948V237.24ZM129.194 237.24H129.856V236.441H130.188C130.836 236.441 131.106 236.2 131.106 235.616C131.106 235.033 130.836 234.792 130.188 234.792H129.194V237.24ZM129.856 235.922V235.31H130.126C130.357 235.31 130.447 235.397 130.447 235.616C130.447 235.836 130.357 235.922 130.126 235.922H129.856ZM134.648 237.24H133.985V234.792H134.979C135.627 234.792 135.897 235.033 135.897 235.616C135.897 236.2 135.627 236.441 134.979 236.441H134.648V237.24ZM134.918 235.31H134.648V235.922H134.918C135.148 235.922 135.238 235.836 135.238 235.616C135.238 235.397 135.148 235.31 134.918 235.31Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M141.8 240.6C141.8 242.257 140.457 243.6 138.8 243.6C137.143 243.6 135.8 242.257 135.8 240.6C135.8 238.943 137.143 237.6 138.8 237.6C140.457 237.6 141.8 238.943 141.8 240.6ZM137.324 242.076C137.172 241.924 137.172 241.677 137.324 241.524L138.248 240.6L137.324 239.676C137.172 239.524 137.172 239.277 137.324 239.124C137.476 238.972 137.723 238.972 137.876 239.124L138.8 240.049L139.724 239.124C139.876 238.972 140.123 238.972 140.276 239.124C140.428 239.277 140.428 239.524 140.276 239.676L139.351 240.6L140.276 241.524C140.428 241.677 140.428 241.924 140.276 242.076C140.123 242.228 139.876 242.228 139.724 242.076L138.8 241.152L137.876 242.076C137.723 242.228 137.476 242.228 137.324 242.076Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M182.545 230.667L177.092 237.601C177.042 237.665 177.011 237.741 177.002 237.822C176.994 237.903 177.008 237.984 177.044 238.057C177.08 238.13 177.136 238.191 177.206 238.234C177.275 238.277 177.356 238.3 177.438 238.3H181.362L180.154 243.08C180.141 243.13 180.14 243.182 180.151 243.232C180.162 243.282 180.184 243.33 180.216 243.37C180.248 243.411 180.289 243.443 180.336 243.466C180.382 243.488 180.434 243.5 180.486 243.5H180.719C180.783 243.5 180.847 243.486 180.905 243.459C180.963 243.432 181.014 243.393 181.055 243.344L186.898 236.411C186.952 236.347 186.986 236.27 186.996 236.189C187.007 236.107 186.994 236.024 186.958 235.949C186.923 235.875 186.867 235.812 186.796 235.767C186.726 235.723 186.644 235.7 186.561 235.7H182.677L183.481 230.927C183.49 230.875 183.487 230.821 183.473 230.769C183.459 230.718 183.433 230.67 183.398 230.63C183.363 230.589 183.32 230.557 183.271 230.534C183.222 230.512 183.169 230.5 183.115 230.5H182.892C182.825 230.5 182.759 230.515 182.699 230.544C182.639 230.573 182.586 230.615 182.545 230.667Z" fill="#FFCE00" />
                      <path d="M194.602 237.744C194.602 237.165 194.639 236.596 194.714 236.036C194.798 235.476 194.943 234.949 195.148 234.454C195.353 233.95 195.638 233.507 196.002 233.124C196.375 232.732 196.842 232.429 197.402 232.214C197.962 231.99 198.643 231.878 199.446 231.878C199.642 231.878 199.866 231.887 200.118 231.906C200.37 231.925 200.58 231.953 200.748 231.99V233.446C200.571 233.39 200.375 233.353 200.16 233.334C199.955 233.306 199.749 233.292 199.544 233.292C198.909 233.292 198.382 233.381 197.962 233.558C197.551 233.726 197.225 233.969 196.982 234.286C196.749 234.603 196.576 234.972 196.464 235.392C196.361 235.803 196.296 236.26 196.268 236.764H196.352C196.492 236.54 196.66 236.339 196.856 236.162C197.061 235.985 197.309 235.845 197.598 235.742C197.887 235.639 198.223 235.588 198.606 235.588C199.185 235.588 199.689 235.714 200.118 235.966C200.547 236.209 200.879 236.563 201.112 237.03C201.355 237.487 201.476 238.047 201.476 238.71C201.476 239.419 201.341 240.031 201.07 240.544C200.799 241.057 200.417 241.454 199.922 241.734C199.427 242.005 198.839 242.14 198.158 242.14C197.654 242.14 197.187 242.051 196.758 241.874C196.329 241.697 195.951 241.431 195.624 241.076C195.297 240.712 195.045 240.255 194.868 239.704C194.691 239.144 194.602 238.491 194.602 237.744ZM198.116 240.698C198.601 240.698 198.993 240.539 199.292 240.222C199.591 239.895 199.74 239.396 199.74 238.724C199.74 238.183 199.609 237.758 199.348 237.45C199.087 237.133 198.695 236.974 198.172 236.974C197.808 236.974 197.491 237.053 197.22 237.212C196.959 237.361 196.753 237.557 196.604 237.8C196.455 238.033 196.38 238.276 196.38 238.528C196.38 238.789 196.413 239.046 196.478 239.298C196.553 239.55 196.665 239.783 196.814 239.998C196.963 240.213 197.145 240.385 197.36 240.516C197.584 240.637 197.836 240.698 198.116 240.698ZM209.432 236.988C209.432 237.8 209.371 238.523 209.25 239.158C209.128 239.793 208.928 240.334 208.648 240.782C208.377 241.221 208.022 241.557 207.584 241.79C207.154 242.023 206.627 242.14 206.002 242.14C205.218 242.14 204.574 241.935 204.07 241.524C203.566 241.113 203.192 240.525 202.95 239.76C202.707 238.985 202.586 238.061 202.586 236.988C202.586 235.915 202.698 234.995 202.922 234.23C203.146 233.465 203.505 232.877 204 232.466C204.504 232.055 205.171 231.85 206.002 231.85C206.786 231.85 207.43 232.055 207.934 232.466C208.438 232.867 208.811 233.455 209.054 234.23C209.306 234.995 209.432 235.915 209.432 236.988ZM204.364 237.002C204.364 237.814 204.415 238.495 204.518 239.046C204.62 239.587 204.788 239.998 205.022 240.278C205.264 240.549 205.591 240.684 206.002 240.684C206.412 240.684 206.734 240.549 206.968 240.278C207.21 240.007 207.383 239.597 207.486 239.046C207.598 238.495 207.654 237.814 207.654 237.002C207.654 236.181 207.598 235.499 207.486 234.958C207.383 234.407 207.21 233.997 206.968 233.726C206.734 233.446 206.412 233.306 206.002 233.306C205.591 233.306 205.264 233.446 205.022 233.726C204.788 233.997 204.62 234.403 204.518 234.944C204.415 235.485 204.364 236.171 204.364 237.002ZM212.781 231.864C213.537 231.864 214.107 232.139 214.489 232.69C214.881 233.231 215.077 233.997 215.077 234.986C215.077 235.975 214.891 236.75 214.517 237.31C214.153 237.861 213.575 238.136 212.781 238.136C212.305 238.136 211.899 238.01 211.563 237.758C211.227 237.506 210.975 237.147 210.807 236.68C210.639 236.204 210.555 235.639 210.555 234.986C210.555 233.997 210.733 233.231 211.087 232.69C211.442 232.139 212.007 231.864 212.781 231.864ZM212.795 233.082C212.525 233.082 212.324 233.241 212.193 233.558C212.072 233.875 212.011 234.351 212.011 234.986C212.011 235.63 212.072 236.115 212.193 236.442C212.324 236.759 212.525 236.918 212.795 236.918C213.075 236.918 213.281 236.759 213.411 236.442C213.542 236.115 213.607 235.635 213.607 235C213.607 234.356 213.542 233.875 213.411 233.558C213.281 233.241 213.075 233.082 212.795 233.082ZM219.627 232.004L214.083 242H212.655L218.199 232.004H219.627ZM219.459 235.854C219.954 235.854 220.369 235.98 220.705 236.232C221.041 236.475 221.298 236.829 221.475 237.296C221.653 237.753 221.741 238.313 221.741 238.976C221.741 239.965 221.555 240.74 221.181 241.3C220.817 241.851 220.239 242.126 219.445 242.126C218.969 242.126 218.563 242 218.227 241.748C217.891 241.496 217.639 241.137 217.471 240.67C217.303 240.194 217.219 239.629 217.219 238.976C217.219 237.987 217.397 237.221 217.751 236.68C218.115 236.129 218.685 235.854 219.459 235.854ZM219.459 237.086C219.189 237.086 218.988 237.245 218.857 237.562C218.736 237.87 218.675 238.346 218.675 238.99C218.675 239.634 218.736 240.119 218.857 240.446C218.988 240.763 219.189 240.922 219.459 240.922C219.739 240.922 219.945 240.763 220.075 240.446C220.215 240.129 220.285 239.643 220.285 238.99C220.285 238.346 220.215 237.87 220.075 237.562C219.945 237.245 219.739 237.086 219.459 237.086Z" fill="#181818" />
                      <path d="M263.06 242.168C261.1 242.168 260.008 241.272 259.938 239.592H261.142C261.226 240.558 261.87 241.048 263.046 241.048C264.488 241.048 265.188 240.32 265.188 238.85V237.506C264.6 238.192 263.774 238.528 262.724 238.528C260.876 238.528 259.812 237.478 259.812 235.49C259.812 233.446 260.932 232.312 263.088 232.312C265.216 232.312 266.42 233.418 266.42 235.546V238.92C266.42 241.034 265.244 242.168 263.06 242.168ZM262.948 237.408C264.026 237.408 264.782 236.904 265.188 235.896V235.574C265.188 234.132 264.46 233.432 263.088 233.432C261.716 233.432 261.058 234.146 261.058 235.462C261.058 236.736 261.688 237.408 262.948 237.408ZM269.172 242V240.838H271.51V234.104C270.726 234.65 269.83 234.762 268.892 234.79V233.698C270.096 233.656 270.936 233.292 271.566 232.48H272.742V240.838H275.08V242H269.172ZM280.184 242.168C278.056 242.168 276.852 241.062 276.852 238.934V235.56C276.852 233.446 278.028 232.312 280.212 232.312C282.172 232.312 283.264 233.208 283.334 234.888H282.13C282.046 233.922 281.402 233.432 280.226 233.432C278.784 233.432 278.084 234.16 278.084 235.63V236.974C278.672 236.288 279.498 235.952 280.548 235.952C282.396 235.952 283.46 237.002 283.46 238.99C283.46 241.034 282.34 242.168 280.184 242.168ZM280.184 241.048C281.556 241.048 282.214 240.334 282.214 239.018C282.214 237.744 281.584 237.072 280.324 237.072C279.246 237.072 278.49 237.576 278.084 238.584V238.906C278.084 240.348 278.812 241.048 280.184 241.048ZM285.372 243.876V243.092C285.764 243.078 286.058 242.77 286.058 242.238V242H285.498V240.572H286.926V241.93C286.926 243.176 286.408 243.848 285.372 243.876ZM289.1 242V241.286C289.1 239.522 289.94 238.472 292.166 237.45C293.846 236.68 294.434 236.05 294.434 235.056C294.434 234.062 293.804 233.432 292.488 233.432C291.158 233.432 290.444 234.062 290.444 235.336V235.532H289.24V235.21C289.24 233.334 290.43 232.312 292.502 232.312C294.574 232.312 295.666 233.362 295.666 235.028C295.666 236.54 294.868 237.464 292.754 238.416C291.004 239.2 290.374 239.816 290.318 240.838H295.638V242H289.1ZM297.522 242V241.286C297.522 239.522 298.362 238.472 300.588 237.45C302.268 236.68 302.856 236.05 302.856 235.056C302.856 234.062 302.226 233.432 300.91 233.432C299.58 233.432 298.866 234.062 298.866 235.336V235.532H297.662V235.21C297.662 233.334 298.852 232.312 300.924 232.312C302.996 232.312 304.088 233.362 304.088 235.028C304.088 236.54 303.29 237.464 301.176 238.416C299.426 239.2 298.796 239.816 298.74 240.838H304.06V242H297.522ZM307.358 242C307.498 238.738 308.8 235.91 311.152 233.656H305.818V232.48H312.58V233.698C310.102 236.078 308.814 238.724 308.674 242H307.358ZM314.534 243.876V243.092C314.926 243.078 315.22 242.77 315.22 242.238V242H314.66V240.572H316.088V241.93C316.088 243.176 315.57 243.848 314.534 243.876ZM319.074 242V240.838H321.412V234.104C320.628 234.65 319.732 234.762 318.794 234.79V233.698C319.998 233.656 320.838 233.292 321.468 232.48H322.644V240.838H324.982V242H319.074ZM329.806 242.168C327.846 242.168 326.754 241.272 326.684 239.592H327.888C327.972 240.558 328.616 241.048 329.792 241.048C331.234 241.048 331.934 240.32 331.934 238.85V237.506C331.346 238.192 330.52 238.528 329.47 238.528C327.622 238.528 326.558 237.478 326.558 235.49C326.558 233.446 327.678 232.312 329.834 232.312C331.962 232.312 333.166 233.418 333.166 235.546V238.92C333.166 241.034 331.99 242.168 329.806 242.168ZM329.694 237.408C330.772 237.408 331.528 236.904 331.934 235.896V235.574C331.934 234.132 331.206 233.432 329.834 233.432C328.462 233.432 327.804 234.146 327.804 235.462C327.804 236.736 328.434 237.408 329.694 237.408ZM338.382 242.168C336.1 242.168 334.868 241.202 334.868 239.438C334.868 238.248 335.428 237.436 336.506 237.072V237.044C335.61 236.694 335.148 235.98 335.148 234.944C335.148 233.278 336.352 232.312 338.396 232.312C340.44 232.312 341.63 233.278 341.63 234.944C341.63 235.98 341.168 236.694 340.258 237.044V237.072C341.336 237.45 341.896 238.248 341.896 239.438C341.896 241.202 340.664 242.168 338.382 242.168ZM338.382 236.568C339.698 236.568 340.412 236.022 340.412 235.014C340.412 233.992 339.684 233.432 338.382 233.432C337.108 233.432 336.366 233.978 336.366 235.014C336.366 236.022 337.066 236.568 338.382 236.568ZM338.382 241.048C339.894 241.048 340.664 240.474 340.664 239.368C340.664 238.262 339.894 237.688 338.382 237.688C336.87 237.688 336.1 238.262 336.1 239.368C336.1 240.474 336.87 241.048 338.382 241.048Z" fill="#181818" />
                      <mask id="path-34-inside-3_389_46231" fill="white">
                        <path d="M20 261H371V309H20V261Z" />
                      </mask>
                      <path d="M371 309V308H20V309V310H371V309Z" fill="#F6F6F6" mask="url(#path-34-inside-3_389_46231)" />
                      <path d="M35.028 287.326C35.028 287.923 34.8833 288.432 34.594 288.852C34.3047 289.263 33.8893 289.58 33.348 289.804C32.816 290.028 32.186 290.14 31.458 290.14C31.0847 290.14 30.7253 290.121 30.38 290.084C30.044 290.047 29.736 289.995 29.456 289.93C29.176 289.855 28.9287 289.767 28.714 289.664V288.46C29.05 288.609 29.4653 288.745 29.96 288.866C30.464 288.987 30.982 289.048 31.514 289.048C32.0087 289.048 32.424 288.983 32.76 288.852C33.096 288.721 33.348 288.535 33.516 288.292C33.684 288.049 33.768 287.765 33.768 287.438C33.768 287.111 33.698 286.836 33.558 286.612C33.418 286.388 33.1753 286.183 32.83 285.996C32.494 285.8 32.0227 285.595 31.416 285.38C30.9867 285.221 30.6087 285.053 30.282 284.876C29.9647 284.689 29.6987 284.479 29.484 284.246C29.2693 284.013 29.106 283.747 28.994 283.448C28.8913 283.149 28.84 282.804 28.84 282.412C28.84 281.88 28.9753 281.427 29.246 281.054C29.5167 280.671 29.89 280.377 30.366 280.172C30.8513 279.967 31.4067 279.864 32.032 279.864C32.5827 279.864 33.0867 279.915 33.544 280.018C34.0013 280.121 34.4167 280.256 34.79 280.424L34.398 281.502C34.0527 281.353 33.6747 281.227 33.264 281.124C32.8627 281.021 32.4427 280.97 32.004 280.97C31.584 280.97 31.234 281.031 30.954 281.152C30.674 281.273 30.464 281.446 30.324 281.67C30.184 281.885 30.114 282.137 30.114 282.426C30.114 282.762 30.184 283.042 30.324 283.266C30.464 283.49 30.6927 283.691 31.01 283.868C31.3273 284.045 31.7567 284.237 32.298 284.442C32.886 284.657 33.3807 284.89 33.782 285.142C34.1927 285.385 34.5007 285.679 34.706 286.024C34.9207 286.369 35.028 286.803 35.028 287.326ZM39.3796 289.132C39.5663 289.132 39.7576 289.118 39.9536 289.09C40.1496 289.053 40.3083 289.015 40.4296 288.978V289.916C40.2989 289.981 40.1123 290.033 39.8696 290.07C39.6269 290.117 39.3936 290.14 39.1696 290.14C38.7776 290.14 38.4136 290.075 38.0776 289.944C37.7509 289.804 37.4849 289.566 37.2796 289.23C37.0743 288.894 36.9716 288.423 36.9716 287.816V283.448H35.9076V282.86L36.9856 282.37L37.4756 280.774H38.2036V282.496H40.3736V283.448H38.2036V287.788C38.2036 288.245 38.3109 288.586 38.5256 288.81C38.7496 289.025 39.0343 289.132 39.3796 289.132ZM44.7742 282.37C45.6889 282.37 46.3655 282.571 46.8042 282.972C47.2429 283.373 47.4622 284.013 47.4622 284.89V290H46.5662L46.3282 288.936H46.2722C46.0575 289.207 45.8335 289.435 45.6002 289.622C45.3762 289.799 45.1149 289.93 44.8162 290.014C44.5269 290.098 44.1722 290.14 43.7522 290.14C43.3042 290.14 42.8982 290.061 42.5342 289.902C42.1795 289.743 41.8995 289.501 41.6942 289.174C41.4889 288.838 41.3862 288.418 41.3862 287.914C41.3862 287.167 41.6802 286.593 42.2682 286.192C42.8562 285.781 43.7615 285.557 44.9842 285.52L46.2582 285.478V285.03C46.2582 284.405 46.1229 283.971 45.8522 283.728C45.5815 283.485 45.1989 283.364 44.7042 283.364C44.3122 283.364 43.9389 283.425 43.5842 283.546C43.2295 283.658 42.8982 283.789 42.5902 283.938L42.2122 283.014C42.5389 282.837 42.9262 282.687 43.3742 282.566C43.8222 282.435 44.2889 282.37 44.7742 282.37ZM45.1382 286.374C44.2049 286.411 43.5562 286.561 43.1922 286.822C42.8375 287.083 42.6602 287.452 42.6602 287.928C42.6602 288.348 42.7862 288.656 43.0382 288.852C43.2995 289.048 43.6309 289.146 44.0322 289.146C44.6669 289.146 45.1942 288.973 45.6142 288.628C46.0342 288.273 46.2442 287.732 46.2442 287.004V286.332L45.1382 286.374ZM53.2798 282.356C53.4198 282.356 53.5692 282.365 53.7278 282.384C53.8958 282.393 54.0405 282.412 54.1618 282.44L54.0078 283.574C53.8865 283.546 53.7512 283.523 53.6018 283.504C53.4618 283.485 53.3265 283.476 53.1958 283.476C52.9065 283.476 52.6312 283.537 52.3698 283.658C52.1085 283.779 51.8752 283.952 51.6698 284.176C51.4645 284.391 51.3012 284.652 51.1798 284.96C51.0678 285.268 51.0118 285.613 51.0118 285.996V290H49.7798V282.496H50.7878L50.9278 283.868H50.9838C51.1425 283.588 51.3338 283.336 51.5578 283.112C51.7818 282.879 52.0385 282.697 52.3278 282.566C52.6172 282.426 52.9345 282.356 53.2798 282.356ZM58.0863 282.356C58.581 282.356 59.0243 282.449 59.4163 282.636C59.8177 282.823 60.1583 283.107 60.4383 283.49H60.5083L60.6763 282.496H61.6563V290.126C61.6563 290.835 61.535 291.428 61.2923 291.904C61.0497 292.389 60.681 292.753 60.1863 292.996C59.6917 293.239 59.0617 293.36 58.2963 293.36C57.755 293.36 57.2557 293.318 56.7983 293.234C56.3503 293.159 55.949 293.043 55.5943 292.884V291.75C55.837 291.871 56.103 291.974 56.3923 292.058C56.6817 292.151 56.9943 292.221 57.3303 292.268C57.6663 292.315 58.0117 292.338 58.3663 292.338C59.0103 292.338 59.5143 292.147 59.8783 291.764C60.2517 291.391 60.4383 290.877 60.4383 290.224V289.93C60.4383 289.818 60.443 289.659 60.4523 289.454C60.4617 289.239 60.471 289.09 60.4803 289.006H60.4243C60.163 289.389 59.8363 289.673 59.4443 289.86C59.0617 290.047 58.6137 290.14 58.1003 290.14C57.1297 290.14 56.369 289.799 55.8183 289.118C55.277 288.437 55.0063 287.485 55.0063 286.262C55.0063 285.459 55.1277 284.769 55.3703 284.19C55.6223 283.602 55.977 283.149 56.4343 282.832C56.8917 282.515 57.4423 282.356 58.0863 282.356ZM58.2543 283.392C57.8343 283.392 57.475 283.504 57.1763 283.728C56.887 283.952 56.663 284.279 56.5043 284.708C56.355 285.137 56.2803 285.66 56.2803 286.276C56.2803 287.2 56.4483 287.909 56.7843 288.404C57.1297 288.889 57.629 289.132 58.2823 289.132C58.665 289.132 58.9917 289.085 59.2623 288.992C59.533 288.889 59.757 288.735 59.9343 288.53C60.1117 288.315 60.2423 288.045 60.3263 287.718C60.4103 287.391 60.4523 287.004 60.4523 286.556V286.262C60.4523 285.581 60.373 285.03 60.2143 284.61C60.065 284.19 59.827 283.882 59.5003 283.686C59.1737 283.49 58.7583 283.392 58.2543 283.392ZM66.8816 282.37C67.7963 282.37 68.4729 282.571 68.9116 282.972C69.3503 283.373 69.5696 284.013 69.5696 284.89V290H68.6736L68.4356 288.936H68.3796C68.1649 289.207 67.9409 289.435 67.7076 289.622C67.4836 289.799 67.2223 289.93 66.9236 290.014C66.6343 290.098 66.2796 290.14 65.8596 290.14C65.4116 290.14 65.0056 290.061 64.6416 289.902C64.2869 289.743 64.0069 289.501 63.8016 289.174C63.5963 288.838 63.4936 288.418 63.4936 287.914C63.4936 287.167 63.7876 286.593 64.3756 286.192C64.9636 285.781 65.8689 285.557 67.0916 285.52L68.3656 285.478V285.03C68.3656 284.405 68.2303 283.971 67.9596 283.728C67.6889 283.485 67.3063 283.364 66.8116 283.364C66.4196 283.364 66.0463 283.425 65.6916 283.546C65.3369 283.658 65.0056 283.789 64.6976 283.938L64.3196 283.014C64.6463 282.837 65.0336 282.687 65.4816 282.566C65.9296 282.435 66.3963 282.37 66.8816 282.37ZM67.2456 286.374C66.3123 286.411 65.6636 286.561 65.2996 286.822C64.9449 287.083 64.7676 287.452 64.7676 287.928C64.7676 288.348 64.8936 288.656 65.1456 288.852C65.4069 289.048 65.7383 289.146 66.1396 289.146C66.7743 289.146 67.3016 288.973 67.7216 288.628C68.1416 288.273 68.3516 287.732 68.3516 287.004V286.332L67.2456 286.374ZM74.3933 289.132C74.5799 289.132 74.7713 289.118 74.9673 289.09C75.1633 289.053 75.3219 289.015 75.4433 288.978V289.916C75.3126 289.981 75.1259 290.033 74.8833 290.07C74.6406 290.117 74.4073 290.14 74.1833 290.14C73.7913 290.14 73.4273 290.075 73.0913 289.944C72.7646 289.804 72.4986 289.566 72.2933 289.23C72.0879 288.894 71.9853 288.423 71.9853 287.816V283.448H70.9213V282.86L71.9993 282.37L72.4893 280.774H73.2173V282.496H75.3873V283.448H73.2173V287.788C73.2173 288.245 73.3246 288.586 73.5393 288.81C73.7633 289.025 74.0479 289.132 74.3933 289.132ZM79.8439 282.356C80.4879 282.356 81.0385 282.496 81.4959 282.776C81.9625 283.056 82.3172 283.453 82.5599 283.966C82.8119 284.47 82.9379 285.063 82.9379 285.744V286.486H77.7999C77.8185 287.335 78.0332 287.984 78.4439 288.432C78.8639 288.871 79.4472 289.09 80.1939 289.09C80.6699 289.09 81.0899 289.048 81.4539 288.964C81.8272 288.871 82.2099 288.74 82.6019 288.572V289.65C82.2192 289.818 81.8412 289.939 81.4679 290.014C81.0945 290.098 80.6512 290.14 80.1379 290.14C79.4285 290.14 78.7985 289.995 78.2479 289.706C77.7065 289.417 77.2819 288.987 76.9739 288.418C76.6752 287.839 76.5259 287.135 76.5259 286.304C76.5259 285.483 76.6612 284.778 76.9319 284.19C77.2119 283.602 77.5992 283.149 78.0939 282.832C78.5979 282.515 79.1812 282.356 79.8439 282.356ZM79.8299 283.364C79.2419 283.364 78.7752 283.555 78.4299 283.938C78.0939 284.311 77.8932 284.834 77.8279 285.506H81.6499C81.6499 285.077 81.5845 284.703 81.4539 284.386C81.3232 284.069 81.1225 283.821 80.8519 283.644C80.5905 283.457 80.2499 283.364 79.8299 283.364Z" fill="#181818" />
                      <rect x="122.6" y="273.6" width="22.8" height="22.8" rx="11.4" stroke="#FF7E55" stroke-width="1.2" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M133.4 290.4L133.4 286.2L134.3 286.2L134.3 290.4L133.4 290.4Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M131.6 290.55C131.6 290.301 131.801 290.1 132.05 290.1H135.35C135.599 290.1 135.8 290.301 135.8 290.55C135.8 290.799 135.599 291 135.35 291H132.05C131.801 291 131.6 290.799 131.6 290.55Z" fill="#303A4C" />
                      <path d="M138.5 286.35C138.5 287.758 137.358 288.9 135.95 288.9C134.542 288.9 133.4 287.758 133.4 286.35C133.4 284.942 134.542 283.8 135.95 283.8C137.358 283.8 138.5 284.942 138.5 286.35Z" fill="#303A4C" />
                      <path d="M136.4 282.9C136.4 284.391 135.191 285.6 133.7 285.6C132.209 285.6 131 284.391 131 282.9C131 281.409 132.209 280.2 133.7 280.2C135.191 280.2 136.4 281.409 136.4 282.9Z" fill="#303A4C" />
                      <path d="M134.3 286.35C134.3 287.758 133.158 288.9 131.75 288.9C130.342 288.9 129.2 287.758 129.2 286.35C129.2 284.942 130.342 283.8 131.75 283.8C133.158 283.8 134.3 284.942 134.3 286.35Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M182.545 278.667L177.092 285.601C177.042 285.665 177.011 285.741 177.002 285.822C176.994 285.903 177.008 285.984 177.044 286.057C177.08 286.13 177.136 286.191 177.206 286.234C177.275 286.277 177.356 286.3 177.438 286.3H181.362L180.154 291.08C180.141 291.13 180.14 291.182 180.151 291.232C180.162 291.282 180.184 291.33 180.216 291.37C180.248 291.411 180.289 291.443 180.336 291.466C180.382 291.488 180.434 291.5 180.486 291.5H180.719C180.783 291.5 180.847 291.486 180.905 291.459C180.963 291.432 181.014 291.393 181.055 291.344L186.898 284.411C186.952 284.347 186.986 284.27 186.996 284.189C187.007 284.107 186.994 284.024 186.958 283.949C186.923 283.875 186.867 283.812 186.796 283.767C186.726 283.723 186.644 283.7 186.561 283.7H182.677L183.481 278.927C183.49 278.875 183.487 278.821 183.473 278.769C183.459 278.718 183.433 278.67 183.398 278.63C183.363 278.589 183.32 278.557 183.271 278.534C183.222 278.512 183.169 278.5 183.115 278.5H182.892C182.825 278.5 182.759 278.515 182.699 278.544C182.639 278.573 182.586 278.615 182.545 278.667Z" fill="#FF5A5A" />
                      <path d="M195.68 290L199.572 281.53H194.462V280.004H201.462V281.194L197.57 290H195.68ZM206.086 283.714C206.72 283.714 207.28 283.831 207.766 284.064C208.251 284.297 208.629 284.638 208.9 285.086C209.18 285.525 209.32 286.066 209.32 286.71C209.32 287.419 209.17 288.031 208.872 288.544C208.573 289.057 208.134 289.454 207.556 289.734C206.977 290.005 206.268 290.14 205.428 290.14C204.905 290.14 204.415 290.093 203.958 290C203.5 289.907 203.104 289.771 202.768 289.594V288.026C203.113 288.213 203.528 288.367 204.014 288.488C204.499 288.609 204.956 288.67 205.386 288.67C205.834 288.67 206.216 288.609 206.534 288.488C206.851 288.357 207.094 288.161 207.262 287.9C207.43 287.629 207.514 287.289 207.514 286.878C207.514 286.318 207.336 285.893 206.982 285.604C206.627 285.315 206.076 285.17 205.33 285.17C205.068 285.17 204.784 285.193 204.476 285.24C204.177 285.287 203.93 285.333 203.734 285.38L202.978 284.96L203.356 280.004H208.62V281.544H204.91L204.7 283.854C204.858 283.826 205.045 283.798 205.26 283.77C205.484 283.733 205.759 283.714 206.086 283.714ZM212.781 279.864C213.537 279.864 214.107 280.139 214.489 280.69C214.881 281.231 215.077 281.997 215.077 282.986C215.077 283.975 214.891 284.75 214.517 285.31C214.153 285.861 213.575 286.136 212.781 286.136C212.305 286.136 211.899 286.01 211.563 285.758C211.227 285.506 210.975 285.147 210.807 284.68C210.639 284.204 210.555 283.639 210.555 282.986C210.555 281.997 210.733 281.231 211.087 280.69C211.442 280.139 212.007 279.864 212.781 279.864ZM212.795 281.082C212.525 281.082 212.324 281.241 212.193 281.558C212.072 281.875 212.011 282.351 212.011 282.986C212.011 283.63 212.072 284.115 212.193 284.442C212.324 284.759 212.525 284.918 212.795 284.918C213.075 284.918 213.281 284.759 213.411 284.442C213.542 284.115 213.607 283.635 213.607 283C213.607 282.356 213.542 281.875 213.411 281.558C213.281 281.241 213.075 281.082 212.795 281.082ZM219.627 280.004L214.083 290H212.655L218.199 280.004H219.627ZM219.459 283.854C219.954 283.854 220.369 283.98 220.705 284.232C221.041 284.475 221.298 284.829 221.475 285.296C221.653 285.753 221.741 286.313 221.741 286.976C221.741 287.965 221.555 288.74 221.181 289.3C220.817 289.851 220.239 290.126 219.445 290.126C218.969 290.126 218.563 290 218.227 289.748C217.891 289.496 217.639 289.137 217.471 288.67C217.303 288.194 217.219 287.629 217.219 286.976C217.219 285.987 217.397 285.221 217.751 284.68C218.115 284.129 218.685 283.854 219.459 283.854ZM219.459 285.086C219.189 285.086 218.988 285.245 218.857 285.562C218.736 285.87 218.675 286.346 218.675 286.99C218.675 287.634 218.736 288.119 218.857 288.446C218.988 288.763 219.189 288.922 219.459 288.922C219.739 288.922 219.945 288.763 220.075 288.446C220.215 288.129 220.285 287.643 220.285 286.99C220.285 286.346 220.215 285.87 220.075 285.562C219.945 285.245 219.739 285.086 219.459 285.086Z" fill="#181818" />
                      <path d="M263.97 290H262.766V283.014C262.766 282.743 262.766 282.515 262.766 282.328C262.775 282.141 262.785 281.969 262.794 281.81C262.803 281.642 262.813 281.469 262.822 281.292C262.673 281.441 262.537 281.567 262.416 281.67C262.295 281.773 262.141 281.903 261.954 282.062L260.89 282.93L260.246 282.104L262.948 280.004H263.97V290ZM269.7 288.53C269.616 288.857 269.508 289.211 269.378 289.594C269.247 289.977 269.102 290.355 268.944 290.728C268.794 291.111 268.645 291.47 268.496 291.806H267.586C267.679 291.451 267.768 291.069 267.852 290.658C267.945 290.257 268.029 289.86 268.104 289.468C268.178 289.067 268.239 288.703 268.286 288.376H269.602L269.7 288.53ZM271.528 285.73C271.528 285.151 271.565 284.582 271.64 284.022C271.724 283.462 271.864 282.935 272.06 282.44C272.256 281.936 272.526 281.493 272.872 281.11C273.217 280.718 273.651 280.415 274.174 280.2C274.706 279.976 275.35 279.864 276.106 279.864C276.302 279.864 276.516 279.873 276.75 279.892C276.992 279.911 277.188 279.943 277.338 279.99V281.04C277.17 280.984 276.978 280.942 276.764 280.914C276.558 280.886 276.348 280.872 276.134 280.872C275.49 280.872 274.953 280.979 274.524 281.194C274.094 281.409 273.754 281.703 273.502 282.076C273.259 282.449 273.082 282.879 272.97 283.364C272.858 283.849 272.788 284.367 272.76 284.918H272.844C272.984 284.694 273.161 284.493 273.376 284.316C273.59 284.139 273.847 283.999 274.146 283.896C274.454 283.793 274.808 283.742 275.21 283.742C275.788 283.742 276.292 283.863 276.722 284.106C277.16 284.339 277.501 284.685 277.744 285.142C277.986 285.59 278.108 286.136 278.108 286.78C278.108 287.471 277.977 288.068 277.716 288.572C277.454 289.076 277.086 289.463 276.61 289.734C276.143 290.005 275.583 290.14 274.93 290.14C274.454 290.14 274.01 290.051 273.6 289.874C273.189 289.697 272.825 289.426 272.508 289.062C272.2 288.698 271.957 288.241 271.78 287.69C271.612 287.13 271.528 286.477 271.528 285.73ZM274.916 289.104C275.504 289.104 275.98 288.917 276.344 288.544C276.708 288.161 276.89 287.573 276.89 286.78C276.89 286.145 276.726 285.641 276.4 285.268C276.082 284.895 275.602 284.708 274.958 284.708C274.519 284.708 274.136 284.801 273.81 284.988C273.483 285.165 273.226 285.394 273.04 285.674C272.862 285.954 272.774 286.243 272.774 286.542C272.774 286.85 272.816 287.153 272.9 287.452C272.993 287.751 273.128 288.026 273.306 288.278C273.492 288.53 273.716 288.731 273.978 288.88C274.248 289.029 274.561 289.104 274.916 289.104ZM286.092 284.988C286.092 285.8 286.031 286.523 285.91 287.158C285.788 287.793 285.592 288.334 285.322 288.782C285.06 289.221 284.715 289.557 284.286 289.79C283.866 290.023 283.357 290.14 282.76 290.14C282.013 290.14 281.392 289.935 280.898 289.524C280.412 289.113 280.048 288.525 279.806 287.76C279.572 286.985 279.456 286.061 279.456 284.988C279.456 283.905 279.563 282.981 279.778 282.216C280.002 281.451 280.356 280.867 280.842 280.466C281.327 280.055 281.966 279.85 282.76 279.85C283.506 279.85 284.127 280.055 284.622 280.466C285.116 280.867 285.485 281.451 285.728 282.216C285.97 282.981 286.092 283.905 286.092 284.988ZM280.688 284.988C280.688 285.903 280.753 286.663 280.884 287.27C281.024 287.877 281.243 288.334 281.542 288.642C281.85 288.941 282.256 289.09 282.76 289.09C283.264 289.09 283.665 288.941 283.964 288.642C284.272 288.343 284.496 287.891 284.636 287.284C284.776 286.668 284.846 285.903 284.846 284.988C284.846 284.073 284.776 283.317 284.636 282.72C284.496 282.113 284.272 281.661 283.964 281.362C283.665 281.054 283.264 280.9 282.76 280.9C282.256 280.9 281.85 281.054 281.542 281.362C281.243 281.661 281.024 282.113 280.884 282.72C280.753 283.317 280.688 284.073 280.688 284.988ZM288.685 290L292.787 281.124H287.397V280.004H294.103V280.956L290.043 290H288.685ZM297.481 288.53C297.397 288.857 297.29 289.211 297.159 289.594C297.028 289.977 296.884 290.355 296.725 290.728C296.576 291.111 296.426 291.47 296.277 291.806H295.367C295.46 291.451 295.549 291.069 295.633 290.658C295.726 290.257 295.81 289.86 295.885 289.468C295.96 289.067 296.02 288.703 296.067 288.376H297.383L297.481 288.53ZM303.509 290H302.305V283.014C302.305 282.743 302.305 282.515 302.305 282.328C302.314 282.141 302.324 281.969 302.333 281.81C302.342 281.642 302.352 281.469 302.361 281.292C302.212 281.441 302.076 281.567 301.955 281.67C301.834 281.773 301.68 281.903 301.493 282.062L300.429 282.93L299.785 282.104L302.487 280.004H303.509V290ZM307.321 285.73C307.321 285.151 307.358 284.582 307.433 284.022C307.517 283.462 307.657 282.935 307.853 282.44C308.049 281.936 308.319 281.493 308.665 281.11C309.01 280.718 309.444 280.415 309.967 280.2C310.499 279.976 311.143 279.864 311.899 279.864C312.095 279.864 312.309 279.873 312.543 279.892C312.785 279.911 312.981 279.943 313.131 279.99V281.04C312.963 280.984 312.771 280.942 312.557 280.914C312.351 280.886 312.141 280.872 311.927 280.872C311.283 280.872 310.746 280.979 310.317 281.194C309.887 281.409 309.547 281.703 309.295 282.076C309.052 282.449 308.875 282.879 308.763 283.364C308.651 283.849 308.581 284.367 308.553 284.918H308.637C308.777 284.694 308.954 284.493 309.169 284.316C309.383 284.139 309.64 283.999 309.939 283.896C310.247 283.793 310.601 283.742 311.003 283.742C311.581 283.742 312.085 283.863 312.515 284.106C312.953 284.339 313.294 284.685 313.537 285.142C313.779 285.59 313.901 286.136 313.901 286.78C313.901 287.471 313.77 288.068 313.509 288.572C313.247 289.076 312.879 289.463 312.403 289.734C311.936 290.005 311.376 290.14 310.723 290.14C310.247 290.14 309.803 290.051 309.393 289.874C308.982 289.697 308.618 289.426 308.301 289.062C307.993 288.698 307.75 288.241 307.573 287.69C307.405 287.13 307.321 286.477 307.321 285.73ZM310.709 289.104C311.297 289.104 311.773 288.917 312.137 288.544C312.501 288.161 312.683 287.573 312.683 286.78C312.683 286.145 312.519 285.641 312.193 285.268C311.875 284.895 311.395 284.708 310.751 284.708C310.312 284.708 309.929 284.801 309.603 284.988C309.276 285.165 309.019 285.394 308.833 285.674C308.655 285.954 308.567 286.243 308.567 286.542C308.567 286.85 308.609 287.153 308.693 287.452C308.786 287.751 308.921 288.026 309.099 288.278C309.285 288.53 309.509 288.731 309.771 288.88C310.041 289.029 310.354 289.104 310.709 289.104ZM321.465 282.342C321.465 282.79 321.381 283.177 321.213 283.504C321.045 283.831 320.802 284.097 320.485 284.302C320.177 284.507 319.813 284.652 319.393 284.736V284.792C320.195 284.885 320.793 285.137 321.185 285.548C321.577 285.959 321.773 286.495 321.773 287.158C321.773 287.737 321.637 288.255 321.367 288.712C321.096 289.16 320.676 289.51 320.107 289.762C319.547 290.014 318.823 290.14 317.937 290.14C317.414 290.14 316.929 290.098 316.481 290.014C316.033 289.939 315.603 289.799 315.193 289.594V288.446C315.613 288.651 316.065 288.815 316.551 288.936C317.036 289.048 317.503 289.104 317.951 289.104C318.847 289.104 319.491 288.931 319.883 288.586C320.284 288.231 320.485 287.746 320.485 287.13C320.485 286.71 320.373 286.374 320.149 286.122C319.934 285.861 319.617 285.669 319.197 285.548C318.777 285.427 318.273 285.366 317.685 285.366H316.719V284.316H317.699C318.249 284.316 318.707 284.237 319.071 284.078C319.444 283.919 319.724 283.7 319.911 283.42C320.107 283.131 320.205 282.799 320.205 282.426C320.205 281.941 320.041 281.567 319.715 281.306C319.388 281.035 318.945 280.9 318.385 280.9C318.03 280.9 317.708 280.937 317.419 281.012C317.129 281.077 316.859 281.175 316.607 281.306C316.364 281.427 316.117 281.572 315.865 281.74L315.249 280.9C315.491 280.713 315.767 280.541 316.075 280.382C316.392 280.223 316.742 280.097 317.125 280.004C317.507 279.911 317.923 279.864 318.371 279.864C319.416 279.864 320.191 280.097 320.695 280.564C321.208 281.031 321.465 281.623 321.465 282.342ZM325.262 288.53C325.178 288.857 325.071 289.211 324.94 289.594C324.81 289.977 324.665 290.355 324.506 290.728C324.357 291.111 324.208 291.47 324.058 291.806H323.148C323.242 291.451 323.33 291.069 323.414 290.658C323.508 290.257 323.592 289.86 323.666 289.468C323.741 289.067 323.802 288.703 323.848 288.376H325.164L325.262 288.53ZM331.29 290H330.086V283.014C330.086 282.743 330.086 282.515 330.086 282.328C330.096 282.141 330.105 281.969 330.114 281.81C330.124 281.642 330.133 281.469 330.142 281.292C329.993 281.441 329.858 281.567 329.736 281.67C329.615 281.773 329.461 281.903 329.274 282.062L328.21 282.93L327.566 282.104L330.268 280.004H331.29V290ZM338.322 279.864C338.91 279.864 339.428 279.957 339.876 280.144C340.324 280.321 340.674 280.587 340.926 280.942C341.187 281.297 341.318 281.735 341.318 282.258C341.318 282.659 341.229 283.009 341.052 283.308C340.884 283.607 340.655 283.873 340.366 284.106C340.077 284.33 339.759 284.531 339.414 284.708C339.825 284.904 340.198 285.128 340.534 285.38C340.87 285.623 341.136 285.907 341.332 286.234C341.537 286.561 341.64 286.953 341.64 287.41C341.64 287.97 341.505 288.455 341.234 288.866C340.963 289.267 340.581 289.58 340.086 289.804C339.601 290.028 339.027 290.14 338.364 290.14C337.645 290.14 337.034 290.033 336.53 289.818C336.035 289.603 335.657 289.3 335.396 288.908C335.144 288.507 335.018 288.021 335.018 287.452C335.018 286.995 335.111 286.598 335.298 286.262C335.494 285.926 335.751 285.637 336.068 285.394C336.385 285.151 336.726 284.946 337.09 284.778C336.763 284.591 336.465 284.381 336.194 284.148C335.933 283.905 335.723 283.63 335.564 283.322C335.415 283.014 335.34 282.655 335.34 282.244C335.34 281.731 335.471 281.301 335.732 280.956C335.993 280.601 336.348 280.331 336.796 280.144C337.244 279.957 337.753 279.864 338.322 279.864ZM336.222 287.466C336.222 287.951 336.395 288.357 336.74 288.684C337.085 289.001 337.617 289.16 338.336 289.16C338.793 289.16 339.176 289.085 339.484 288.936C339.792 288.787 340.025 288.581 340.184 288.32C340.352 288.059 340.436 287.76 340.436 287.424C340.436 287.097 340.347 286.813 340.17 286.57C340.002 286.318 339.759 286.094 339.442 285.898C339.134 285.702 338.765 285.525 338.336 285.366L338.112 285.282C337.701 285.459 337.356 285.651 337.076 285.856C336.796 286.061 336.581 286.295 336.432 286.556C336.292 286.817 336.222 287.121 336.222 287.466ZM338.308 280.858C337.795 280.858 337.37 280.984 337.034 281.236C336.707 281.479 336.544 281.833 336.544 282.3C336.544 282.645 336.623 282.935 336.782 283.168C336.95 283.401 337.174 283.602 337.454 283.77C337.734 283.929 338.042 284.083 338.378 284.232C338.705 284.092 338.994 283.938 339.246 283.77C339.507 283.602 339.713 283.401 339.862 283.168C340.021 282.925 340.1 282.636 340.1 282.3C340.1 281.833 339.937 281.479 339.61 281.236C339.283 280.984 338.849 280.858 338.308 280.858ZM346.334 279.864C346.922 279.864 347.44 279.957 347.888 280.144C348.336 280.321 348.686 280.587 348.938 280.942C349.199 281.297 349.33 281.735 349.33 282.258C349.33 282.659 349.241 283.009 349.064 283.308C348.896 283.607 348.667 283.873 348.378 284.106C348.088 284.33 347.771 284.531 347.426 284.708C347.836 284.904 348.21 285.128 348.546 285.38C348.882 285.623 349.148 285.907 349.344 286.234C349.549 286.561 349.652 286.953 349.652 287.41C349.652 287.97 349.516 288.455 349.246 288.866C348.975 289.267 348.592 289.58 348.098 289.804C347.612 290.028 347.038 290.14 346.376 290.14C345.657 290.14 345.046 290.033 344.542 289.818C344.047 289.603 343.669 289.3 343.408 288.908C343.156 288.507 343.03 288.021 343.03 287.452C343.03 286.995 343.123 286.598 343.31 286.262C343.506 285.926 343.762 285.637 344.08 285.394C344.397 285.151 344.738 284.946 345.102 284.778C344.775 284.591 344.476 284.381 344.206 284.148C343.944 283.905 343.734 283.63 343.576 283.322C343.426 283.014 343.352 282.655 343.352 282.244C343.352 281.731 343.482 281.301 343.744 280.956C344.005 280.601 344.36 280.331 344.808 280.144C345.256 279.957 345.764 279.864 346.334 279.864ZM344.234 287.466C344.234 287.951 344.406 288.357 344.752 288.684C345.097 289.001 345.629 289.16 346.348 289.16C346.805 289.16 347.188 289.085 347.496 288.936C347.804 288.787 348.037 288.581 348.196 288.32C348.364 288.059 348.448 287.76 348.448 287.424C348.448 287.097 348.359 286.813 348.182 286.57C348.014 286.318 347.771 286.094 347.454 285.898C347.146 285.702 346.777 285.525 346.348 285.366L346.124 285.282C345.713 285.459 345.368 285.651 345.088 285.856C344.808 286.061 344.593 286.295 344.444 286.556C344.304 286.817 344.234 287.121 344.234 287.466ZM346.32 280.858C345.806 280.858 345.382 280.984 345.046 281.236C344.719 281.479 344.556 281.833 344.556 282.3C344.556 282.645 344.635 282.935 344.794 283.168C344.962 283.401 345.186 283.602 345.466 283.77C345.746 283.929 346.054 284.083 346.39 284.232C346.716 284.092 347.006 283.938 347.258 283.77C347.519 283.602 347.724 283.401 347.874 283.168C348.032 282.925 348.112 282.636 348.112 282.3C348.112 281.833 347.948 281.479 347.622 281.236C347.295 280.984 346.861 280.858 346.32 280.858Z" fill="#181818" />
                      <path d="M32.214 328.004C33.0447 328.004 33.74 328.083 34.3 328.242C34.8693 328.401 35.294 328.662 35.574 329.026C35.8633 329.39 36.008 329.875 36.008 330.482C36.008 330.874 35.9333 331.224 35.784 331.532C35.644 331.831 35.4293 332.083 35.14 332.288C34.86 332.484 34.5147 332.619 34.104 332.694V332.764C34.524 332.829 34.902 332.951 35.238 333.128C35.5833 333.305 35.854 333.557 36.05 333.884C36.246 334.211 36.344 334.635 36.344 335.158C36.344 335.765 36.204 336.283 35.924 336.712C35.644 337.132 35.2427 337.454 34.72 337.678C34.2067 337.893 33.5907 338 32.872 338H29.358V328.004H32.214ZM32.466 332.26C33.3247 332.26 33.9127 332.125 34.23 331.854C34.5473 331.574 34.706 331.163 34.706 330.622C34.706 330.071 34.51 329.679 34.118 329.446C33.7353 329.203 33.1193 329.082 32.27 329.082H30.618V332.26H32.466ZM30.618 333.31V336.936H32.634C33.5207 336.936 34.1367 336.763 34.482 336.418C34.8273 336.073 35 335.62 35 335.06C35 334.705 34.9207 334.397 34.762 334.136C34.6127 333.875 34.356 333.674 33.992 333.534C33.6373 333.385 33.152 333.31 32.536 333.31H30.618ZM39.5275 330.496V338H38.2955V330.496H39.5275ZM38.9255 327.682C39.1121 327.682 39.2755 327.747 39.4155 327.878C39.5648 327.999 39.6395 328.195 39.6395 328.466C39.6395 328.727 39.5648 328.923 39.4155 329.054C39.2755 329.185 39.1121 329.25 38.9255 329.25C38.7201 329.25 38.5475 329.185 38.4075 329.054C38.2675 328.923 38.1975 328.727 38.1975 328.466C38.1975 328.195 38.2675 327.999 38.4075 327.878C38.5475 327.747 38.7201 327.682 38.9255 327.682ZM45.5168 330.356C46.4128 330.356 47.0895 330.575 47.5468 331.014C48.0042 331.443 48.2328 332.143 48.2328 333.114V338H47.0148V333.198C47.0148 332.591 46.8795 332.139 46.6088 331.84C46.3382 331.541 45.9135 331.392 45.3348 331.392C44.5042 331.392 43.9302 331.625 43.6128 332.092C43.2955 332.559 43.1368 333.231 43.1368 334.108V338H41.9048V330.496H42.8988L43.0808 331.518H43.1508C43.3188 331.257 43.5242 331.042 43.7668 330.874C44.0188 330.697 44.2942 330.566 44.5928 330.482C44.8915 330.398 45.1995 330.356 45.5168 330.356ZM53.4011 330.37C54.3158 330.37 54.9925 330.571 55.4311 330.972C55.8698 331.373 56.0891 332.013 56.0891 332.89V338H55.1931L54.9551 336.936H54.8991C54.6845 337.207 54.4605 337.435 54.2271 337.622C54.0031 337.799 53.7418 337.93 53.4431 338.014C53.1538 338.098 52.7991 338.14 52.3791 338.14C51.9311 338.14 51.5251 338.061 51.1611 337.902C50.8065 337.743 50.5265 337.501 50.3211 337.174C50.1158 336.838 50.0131 336.418 50.0131 335.914C50.0131 335.167 50.3071 334.593 50.8951 334.192C51.4831 333.781 52.3885 333.557 53.6111 333.52L54.8851 333.478V333.03C54.8851 332.405 54.7498 331.971 54.4791 331.728C54.2085 331.485 53.8258 331.364 53.3311 331.364C52.9391 331.364 52.5658 331.425 52.2111 331.546C51.8565 331.658 51.5251 331.789 51.2171 331.938L50.8391 331.014C51.1658 330.837 51.5531 330.687 52.0011 330.566C52.4491 330.435 52.9158 330.37 53.4011 330.37ZM53.7651 334.374C52.8318 334.411 52.1831 334.561 51.8191 334.822C51.4645 335.083 51.2871 335.452 51.2871 335.928C51.2871 336.348 51.4131 336.656 51.6651 336.852C51.9265 337.048 52.2578 337.146 52.6591 337.146C53.2938 337.146 53.8211 336.973 54.2411 336.628C54.6611 336.273 54.8711 335.732 54.8711 335.004V334.332L53.7651 334.374ZM62.0188 330.356C62.9148 330.356 63.5915 330.575 64.0488 331.014C64.5061 331.443 64.7348 332.143 64.7348 333.114V338H63.5168V333.198C63.5168 332.591 63.3815 332.139 63.1108 331.84C62.8401 331.541 62.4155 331.392 61.8368 331.392C61.0061 331.392 60.4321 331.625 60.1148 332.092C59.7975 332.559 59.6388 333.231 59.6388 334.108V338H58.4068V330.496H59.4008L59.5828 331.518H59.6528C59.8208 331.257 60.0261 331.042 60.2688 330.874C60.5208 330.697 60.7961 330.566 61.0948 330.482C61.3935 330.398 61.7015 330.356 62.0188 330.356ZM70.0711 338.14C69.4084 338.14 68.8158 338.005 68.2931 337.734C67.7798 337.463 67.3738 337.043 67.0751 336.474C66.7858 335.905 66.6411 335.177 66.6411 334.29C66.6411 333.366 66.7951 332.615 67.1031 332.036C67.4111 331.457 67.8264 331.033 68.3491 330.762C68.8811 330.491 69.4831 330.356 70.1551 330.356C70.5378 330.356 70.9064 330.398 71.2611 330.482C71.6158 330.557 71.9051 330.65 72.1291 330.762L71.7511 331.784C71.5271 331.7 71.2658 331.621 70.9671 331.546C70.6684 331.471 70.3884 331.434 70.1271 331.434C69.6231 331.434 69.2078 331.541 68.8811 331.756C68.5544 331.971 68.3118 332.288 68.1531 332.708C67.9944 333.128 67.9151 333.651 67.9151 334.276C67.9151 334.873 67.9944 335.382 68.1531 335.802C68.3118 336.222 68.5498 336.539 68.8671 336.754C69.1844 336.969 69.5811 337.076 70.0571 337.076C70.4678 337.076 70.8271 337.034 71.1351 336.95C71.4524 336.866 71.7418 336.763 72.0031 336.642V337.734C71.7511 337.865 71.4711 337.963 71.1631 338.028C70.8644 338.103 70.5004 338.14 70.0711 338.14ZM76.6857 330.356C77.3297 330.356 77.8803 330.496 78.3377 330.776C78.8043 331.056 79.159 331.453 79.4017 331.966C79.6537 332.47 79.7797 333.063 79.7797 333.744V334.486H74.6417C74.6603 335.335 74.875 335.984 75.2857 336.432C75.7057 336.871 76.289 337.09 77.0357 337.09C77.5117 337.09 77.9317 337.048 78.2957 336.964C78.669 336.871 79.0517 336.74 79.4437 336.572V337.65C79.061 337.818 78.683 337.939 78.3097 338.014C77.9363 338.098 77.493 338.14 76.9797 338.14C76.2703 338.14 75.6403 337.995 75.0897 337.706C74.5483 337.417 74.1237 336.987 73.8157 336.418C73.517 335.839 73.3677 335.135 73.3677 334.304C73.3677 333.483 73.503 332.778 73.7737 332.19C74.0537 331.602 74.441 331.149 74.9357 330.832C75.4397 330.515 76.023 330.356 76.6857 330.356ZM76.6717 331.364C76.0837 331.364 75.617 331.555 75.2717 331.938C74.9357 332.311 74.735 332.834 74.6697 333.506H78.4917C78.4917 333.077 78.4263 332.703 78.2957 332.386C78.165 332.069 77.9643 331.821 77.6937 331.644C77.4323 331.457 77.0917 331.364 76.6717 331.364Z" fill="#181818" />
                      <rect x="122.6" y="321.6" width="22.8" height="22.8" rx="11.4" stroke="#48C695" stroke-width="1.2" />
                      <path d="M128.75 331.8H139.25L138.089 337.8H129.911L128.75 331.8Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M128.172 331.323C128.314 331.15 128.526 331.05 128.75 331.05H139.25C139.474 331.05 139.686 331.15 139.828 331.323C139.971 331.495 140.029 331.723 139.986 331.942L138.826 337.942C138.758 338.295 138.449 338.55 138.089 338.55H129.911C129.551 338.55 129.242 338.295 129.174 337.942L128.014 331.942C127.971 331.723 128.029 331.495 128.172 331.323ZM129.659 332.55L130.529 337.05H137.471L138.341 332.55H129.659Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M134 328.613C133.026 328.613 132.312 329.333 132.312 330.133V331.8C132.312 332.111 132.061 332.363 131.75 332.363C131.439 332.363 131.188 332.111 131.188 331.8V330.133C131.188 328.632 132.488 327.488 134 327.488C135.512 327.488 136.812 328.632 136.812 330.133V331.8C136.812 332.111 136.561 332.363 136.25 332.363C135.939 332.363 135.687 332.111 135.687 331.8V330.133C135.687 329.333 134.974 328.613 134 328.613Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M182.545 326.667L177.092 333.601C177.042 333.665 177.011 333.741 177.002 333.822C176.994 333.903 177.008 333.984 177.044 334.057C177.08 334.13 177.136 334.191 177.206 334.234C177.275 334.277 177.356 334.3 177.438 334.3H181.362L180.154 339.08C180.141 339.13 180.14 339.182 180.151 339.232C180.162 339.282 180.184 339.33 180.216 339.37C180.248 339.411 180.289 339.443 180.336 339.466C180.382 339.488 180.434 339.5 180.486 339.5H180.719C180.783 339.5 180.847 339.486 180.905 339.459C180.963 339.432 181.014 339.393 181.055 339.344L186.898 332.411C186.952 332.347 186.986 332.27 186.996 332.189C187.007 332.107 186.994 332.024 186.958 331.949C186.923 331.875 186.867 331.812 186.796 331.767C186.726 331.723 186.644 331.7 186.561 331.7H182.677L183.481 326.927C183.49 326.875 183.487 326.821 183.473 326.769C183.459 326.718 183.433 326.67 183.398 326.63C183.363 326.589 183.32 326.557 183.271 326.534C183.222 326.512 183.169 326.5 183.115 326.5H182.892C182.825 326.5 182.759 326.515 182.699 326.544C182.639 326.573 182.586 326.615 182.545 326.667Z" fill="#48C695" />
                      <path d="M199.474 338H197.71V331.77C197.71 331.565 197.71 331.355 197.71 331.14C197.719 330.925 197.729 330.711 197.738 330.496C197.747 330.272 197.757 330.067 197.766 329.88C197.673 329.973 197.556 330.085 197.416 330.216C197.276 330.337 197.131 330.463 196.982 330.594L195.862 331.49L194.98 330.398L198.004 328.004H199.474V338ZM209.432 332.988C209.432 333.8 209.371 334.523 209.25 335.158C209.128 335.793 208.928 336.334 208.648 336.782C208.377 337.221 208.022 337.557 207.584 337.79C207.154 338.023 206.627 338.14 206.002 338.14C205.218 338.14 204.574 337.935 204.07 337.524C203.566 337.113 203.192 336.525 202.95 335.76C202.707 334.985 202.586 334.061 202.586 332.988C202.586 331.915 202.698 330.995 202.922 330.23C203.146 329.465 203.505 328.877 204 328.466C204.504 328.055 205.171 327.85 206.002 327.85C206.786 327.85 207.43 328.055 207.934 328.466C208.438 328.867 208.811 329.455 209.054 330.23C209.306 330.995 209.432 331.915 209.432 332.988ZM204.364 333.002C204.364 333.814 204.415 334.495 204.518 335.046C204.62 335.587 204.788 335.998 205.022 336.278C205.264 336.549 205.591 336.684 206.002 336.684C206.412 336.684 206.734 336.549 206.968 336.278C207.21 336.007 207.383 335.597 207.486 335.046C207.598 334.495 207.654 333.814 207.654 333.002C207.654 332.181 207.598 331.499 207.486 330.958C207.383 330.407 207.21 329.997 206.968 329.726C206.734 329.446 206.412 329.306 206.002 329.306C205.591 329.306 205.264 329.446 205.022 329.726C204.788 329.997 204.62 330.403 204.518 330.944C204.415 331.485 204.364 332.171 204.364 333.002ZM212.781 327.864C213.537 327.864 214.107 328.139 214.489 328.69C214.881 329.231 215.077 329.997 215.077 330.986C215.077 331.975 214.891 332.75 214.517 333.31C214.153 333.861 213.575 334.136 212.781 334.136C212.305 334.136 211.899 334.01 211.563 333.758C211.227 333.506 210.975 333.147 210.807 332.68C210.639 332.204 210.555 331.639 210.555 330.986C210.555 329.997 210.733 329.231 211.087 328.69C211.442 328.139 212.007 327.864 212.781 327.864ZM212.795 329.082C212.525 329.082 212.324 329.241 212.193 329.558C212.072 329.875 212.011 330.351 212.011 330.986C212.011 331.63 212.072 332.115 212.193 332.442C212.324 332.759 212.525 332.918 212.795 332.918C213.075 332.918 213.281 332.759 213.411 332.442C213.542 332.115 213.607 331.635 213.607 331C213.607 330.356 213.542 329.875 213.411 329.558C213.281 329.241 213.075 329.082 212.795 329.082ZM219.627 328.004L214.083 338H212.655L218.199 328.004H219.627ZM219.459 331.854C219.954 331.854 220.369 331.98 220.705 332.232C221.041 332.475 221.298 332.829 221.475 333.296C221.653 333.753 221.741 334.313 221.741 334.976C221.741 335.965 221.555 336.74 221.181 337.3C220.817 337.851 220.239 338.126 219.445 338.126C218.969 338.126 218.563 338 218.227 337.748C217.891 337.496 217.639 337.137 217.471 336.67C217.303 336.194 217.219 335.629 217.219 334.976C217.219 333.987 217.397 333.221 217.751 332.68C218.115 332.129 218.685 331.854 219.459 331.854ZM219.459 333.086C219.189 333.086 218.988 333.245 218.857 333.562C218.736 333.87 218.675 334.346 218.675 334.99C218.675 335.634 218.736 336.119 218.857 336.446C218.988 336.763 219.189 336.922 219.459 336.922C219.739 336.922 219.945 336.763 220.075 336.446C220.215 336.129 220.285 335.643 220.285 334.99C220.285 334.346 220.215 333.87 220.075 333.562C219.945 333.245 219.739 333.086 219.459 333.086Z" fill="#181818" />
                      <path d="M259.938 338V337.286C259.938 335.522 260.778 334.472 263.004 333.45C264.684 332.68 265.272 332.05 265.272 331.056C265.272 330.062 264.642 329.432 263.326 329.432C261.996 329.432 261.282 330.062 261.282 331.336V331.532H260.078V331.21C260.078 329.334 261.268 328.312 263.34 328.312C265.412 328.312 266.504 329.362 266.504 331.028C266.504 332.54 265.706 333.464 263.592 334.416C261.842 335.2 261.212 335.816 261.156 336.838H266.476V338H259.938ZM271.482 338.168C269.522 338.168 268.43 337.272 268.36 335.592H269.564C269.648 336.558 270.292 337.048 271.468 337.048C272.91 337.048 273.61 336.32 273.61 334.85V333.506C273.022 334.192 272.196 334.528 271.146 334.528C269.298 334.528 268.234 333.478 268.234 331.49C268.234 329.446 269.354 328.312 271.51 328.312C273.638 328.312 274.842 329.418 274.842 331.546V334.92C274.842 337.034 273.666 338.168 271.482 338.168ZM271.37 333.408C272.448 333.408 273.204 332.904 273.61 331.896V331.574C273.61 330.132 272.882 329.432 271.51 329.432C270.138 329.432 269.48 330.146 269.48 331.462C269.48 332.736 270.11 333.408 271.37 333.408ZM280.058 338.168C277.93 338.168 276.782 337.062 276.782 335.004V331.476C276.782 329.418 277.93 328.312 280.058 328.312C282.186 328.312 283.334 329.418 283.334 331.476V335.004C283.334 337.062 282.186 338.168 280.058 338.168ZM280.058 337.048C281.43 337.048 282.102 336.348 282.102 334.92V331.56C282.102 330.132 281.43 329.432 280.058 329.432C278.686 329.432 278.014 330.132 278.014 331.56V334.92C278.014 336.348 278.686 337.048 280.058 337.048ZM285.372 339.876V339.092C285.764 339.078 286.058 338.77 286.058 338.238V338H285.498V336.572H286.926V337.93C286.926 339.176 286.408 339.848 285.372 339.876ZM292.376 338.168C290.248 338.168 289.1 337.062 289.1 335.004V331.476C289.1 329.418 290.248 328.312 292.376 328.312C294.504 328.312 295.652 329.418 295.652 331.476V335.004C295.652 337.062 294.504 338.168 292.376 338.168ZM292.376 337.048C293.748 337.048 294.42 336.348 294.42 334.92V331.56C294.42 330.132 293.748 329.432 292.376 329.432C291.004 329.432 290.332 330.132 290.332 331.56V334.92C290.332 336.348 291.004 337.048 292.376 337.048ZM300.798 338.168C298.516 338.168 297.284 337.202 297.284 335.438C297.284 334.248 297.844 333.436 298.922 333.072V333.044C298.026 332.694 297.564 331.98 297.564 330.944C297.564 329.278 298.768 328.312 300.812 328.312C302.856 328.312 304.046 329.278 304.046 330.944C304.046 331.98 303.584 332.694 302.674 333.044V333.072C303.752 333.45 304.312 334.248 304.312 335.438C304.312 337.202 303.08 338.168 300.798 338.168ZM300.798 332.568C302.114 332.568 302.828 332.022 302.828 331.014C302.828 329.992 302.1 329.432 300.798 329.432C299.524 329.432 298.782 329.978 298.782 331.014C298.782 332.022 299.482 332.568 300.798 332.568ZM300.798 337.048C302.31 337.048 303.08 336.474 303.08 335.368C303.08 334.262 302.31 333.688 300.798 333.688C299.286 333.688 298.516 334.262 298.516 335.368C298.516 336.474 299.286 337.048 300.798 337.048ZM309.346 338.168C307.218 338.168 306.014 337.062 306.014 334.934V331.56C306.014 329.446 307.19 328.312 309.374 328.312C311.334 328.312 312.426 329.208 312.496 330.888H311.292C311.208 329.922 310.564 329.432 309.388 329.432C307.946 329.432 307.246 330.16 307.246 331.63V332.974C307.834 332.288 308.66 331.952 309.71 331.952C311.558 331.952 312.622 333.002 312.622 334.99C312.622 337.034 311.502 338.168 309.346 338.168ZM309.346 337.048C310.718 337.048 311.376 336.334 311.376 335.018C311.376 333.744 310.746 333.072 309.486 333.072C308.408 333.072 307.652 333.576 307.246 334.584V334.906C307.246 336.348 307.974 337.048 309.346 337.048ZM314.534 339.876V339.092C314.926 339.078 315.22 338.77 315.22 338.238V338H314.66V336.572H316.088V337.93C316.088 339.176 315.57 339.848 314.534 339.876ZM321.664 338.168C319.536 338.168 318.332 337.062 318.332 334.934V331.56C318.332 329.446 319.508 328.312 321.692 328.312C323.652 328.312 324.744 329.208 324.814 330.888H323.61C323.526 329.922 322.882 329.432 321.706 329.432C320.264 329.432 319.564 330.16 319.564 331.63V332.974C320.152 332.288 320.978 331.952 322.028 331.952C323.876 331.952 324.94 333.002 324.94 334.99C324.94 337.034 323.82 338.168 321.664 338.168ZM321.664 337.048C323.036 337.048 323.694 336.334 323.694 335.018C323.694 333.744 323.064 333.072 321.804 333.072C320.726 333.072 319.97 333.576 319.564 334.584V334.906C319.564 336.348 320.292 337.048 321.664 337.048ZM327.496 338V336.838H329.834V330.104C329.05 330.65 328.154 330.762 327.216 330.79V329.698C328.42 329.656 329.26 329.292 329.89 328.48H331.066V336.838H333.404V338H327.496ZM338.508 338.168C336.38 338.168 335.176 337.062 335.176 334.934V331.56C335.176 329.446 336.352 328.312 338.536 328.312C340.496 328.312 341.588 329.208 341.658 330.888H340.454C340.37 329.922 339.726 329.432 338.55 329.432C337.108 329.432 336.408 330.16 336.408 331.63V332.974C336.996 332.288 337.822 331.952 338.872 331.952C340.72 331.952 341.784 333.002 341.784 334.99C341.784 337.034 340.664 338.168 338.508 338.168ZM338.508 337.048C339.88 337.048 340.538 336.334 340.538 335.018C340.538 333.744 339.908 333.072 338.648 333.072C337.57 333.072 336.814 333.576 336.408 334.584V334.906C336.408 336.348 337.136 337.048 338.508 337.048Z" fill="#181818" />
                      <path d="M35.7289 105H29.3843V93.2336H35.7289V94.9969H31.5926V97.9962H35.4653V99.7595H31.5926V103.22H35.7289V105ZM42.4932 95.9033C43.427 95.9033 44.1631 96.1614 44.7014 96.6778C45.2398 97.1942 45.5089 98.0291 45.5089 99.1827V105H43.3171V99.5947C43.3171 98.9245 43.2018 98.4246 42.9711 98.0951C42.7404 97.7545 42.3778 97.5842 41.8834 97.5842C41.1473 97.5842 40.6474 97.8479 40.3838 98.3752C40.1201 98.8916 39.9883 99.6441 39.9883 100.633V105H37.7965V96.0681H39.4774L39.7905 97.2381H39.8729C40.0707 96.9305 40.3014 96.6778 40.565 96.4801C40.8287 96.2823 41.1254 96.1395 41.4549 96.0516C41.7845 95.9527 42.1306 95.9033 42.4932 95.9033ZM51.3324 103.5C51.5741 103.5 51.8048 103.478 52.0245 103.434C52.2553 103.38 52.4695 103.319 52.6672 103.253V104.802C52.4365 104.901 52.1564 104.984 51.8268 105.049C51.4972 105.126 51.1291 105.165 50.7227 105.165C50.2173 105.165 49.7668 105.082 49.3713 104.918C48.9758 104.742 48.6627 104.445 48.432 104.028C48.2123 103.61 48.1024 103.028 48.1024 102.281V97.6336H46.9818V96.7272L48.2342 96.0021L48.8934 94.107H50.2777V96.0681H52.5848V97.6336H50.2777V102.264C50.2777 102.682 50.3711 102.995 50.5579 103.204C50.7556 103.401 51.0138 103.5 51.3324 103.5ZM56.4839 96.0681V105H54.3086V96.0681H56.4839ZM55.4128 92.6238C55.7314 92.6238 56.006 92.7062 56.2367 92.871C56.4675 93.0248 56.5828 93.305 56.5828 93.7115C56.5828 94.107 56.4675 94.3926 56.2367 94.5684C56.006 94.7332 55.7314 94.8156 55.4128 94.8156C55.0722 94.8156 54.7865 94.7332 54.5558 94.5684C54.3251 94.3926 54.2098 94.107 54.2098 93.7115C54.2098 93.305 54.3251 93.0248 54.5558 92.871C54.7865 92.7062 55.0722 92.6238 55.4128 92.6238ZM62.3563 103.5C62.598 103.5 62.8288 103.478 63.0485 103.434C63.2792 103.38 63.4934 103.319 63.6912 103.253V104.802C63.4605 104.901 63.1803 104.984 62.8507 105.049C62.5211 105.126 62.1531 105.165 61.7466 105.165C61.2412 105.165 60.7908 105.082 60.3953 104.918C59.9998 104.742 59.6866 104.445 59.4559 104.028C59.2362 103.61 59.1263 103.028 59.1263 102.281V97.6336H58.0057V96.7272L59.2582 96.0021L59.9174 94.107H61.3016V96.0681H63.6088V97.6336H61.3016V102.264C61.3016 102.682 61.395 102.995 61.5818 103.204C61.7796 103.401 62.0377 103.5 62.3563 103.5ZM67.5079 96.0681V105H65.3326V96.0681H67.5079ZM66.4367 92.6238C66.7553 92.6238 67.03 92.7062 67.2607 92.871C67.4914 93.0248 67.6068 93.305 67.6068 93.7115C67.6068 94.107 67.4914 94.3926 67.2607 94.5684C67.03 94.7332 66.7553 94.8156 66.4367 94.8156C66.0961 94.8156 65.8105 94.7332 65.5798 94.5684C65.3491 94.3926 65.2337 94.107 65.2337 93.7115C65.2337 93.305 65.3491 93.0248 65.5798 92.871C65.8105 92.7062 66.0961 92.6238 66.4367 92.6238ZM73.3968 95.9033C74.1658 95.9033 74.825 96.0681 75.3743 96.3977C75.9346 96.7163 76.3686 97.1777 76.6762 97.7819C76.9838 98.3752 77.1376 99.1003 77.1376 99.9572V101.012H71.6664C71.6884 101.825 71.8861 102.457 72.2597 102.907C72.6442 103.347 73.1825 103.566 73.8747 103.566C74.424 103.566 74.9129 103.511 75.3414 103.401C75.7698 103.281 76.2148 103.11 76.6762 102.891V104.555C76.2587 104.764 75.8248 104.918 75.3743 105.016C74.9239 105.115 74.3691 105.165 73.7099 105.165C72.8749 105.165 72.1333 105 71.4851 104.67C70.8479 104.33 70.348 103.819 69.9855 103.138C69.6229 102.457 69.4417 101.611 69.4417 100.6C69.4417 99.5782 69.6065 98.7213 69.9361 98.0291C70.2656 97.326 70.7271 96.7987 71.3203 96.4471C71.9246 96.0845 72.6167 95.9033 73.3968 95.9033ZM73.4297 97.4359C72.9353 97.4359 72.5343 97.6171 72.2267 97.9797C71.9301 98.3313 71.7543 98.8586 71.6994 99.5617H75.0612C75.0612 99.1443 75.0008 98.7762 74.8799 98.4576C74.7591 98.139 74.5778 97.8918 74.3361 97.716C74.1054 97.5293 73.8033 97.4359 73.4297 97.4359ZM84.8948 102.413C84.8948 103.006 84.7629 103.511 84.4992 103.929C84.2356 104.335 83.8456 104.643 83.3292 104.852C82.8128 105.06 82.1646 105.165 81.3846 105.165C80.7913 105.165 80.275 105.121 79.8355 105.033C79.3961 104.945 78.9731 104.808 78.5666 104.621V102.858C79.006 103.066 79.4785 103.242 79.9838 103.385C80.5002 103.528 80.9671 103.599 81.3846 103.599C81.879 103.599 82.236 103.511 82.4558 103.336C82.6755 103.16 82.7854 102.924 82.7854 102.627C82.7854 102.451 82.7359 102.292 82.6371 102.149C82.5492 102.006 82.3624 101.858 82.0767 101.704C81.8021 101.539 81.4011 101.336 80.8737 101.094C80.3574 100.864 79.9289 100.633 79.5883 100.402C79.2478 100.171 78.9896 99.8968 78.8138 99.5782C78.638 99.2486 78.5501 98.8366 78.5501 98.3422C78.5501 97.5402 78.8522 96.936 79.4565 96.5295C80.0717 96.112 80.8737 95.9033 81.8625 95.9033C82.4008 95.9033 82.9007 95.9582 83.3622 96.0681C83.8346 96.1669 84.307 96.3317 84.7794 96.5624L84.1367 98.0951C83.873 97.9742 83.6039 97.8698 83.3292 97.7819C83.0655 97.6831 82.8073 97.6062 82.5547 97.5512C82.313 97.4963 82.0713 97.4688 81.8296 97.4688C81.445 97.4688 81.1539 97.5402 80.9561 97.6831C80.7584 97.8149 80.6595 98.0072 80.6595 98.2598C80.6595 98.4356 80.7089 98.5949 80.8078 98.7378C80.9067 98.8696 81.0935 99.0069 81.3681 99.1497C81.6428 99.2926 82.0328 99.4738 82.5382 99.6936C83.0435 99.8913 83.472 100.106 83.8236 100.336C84.1751 100.556 84.4388 100.831 84.6146 101.16C84.8014 101.49 84.8948 101.907 84.8948 102.413Z" fill="#181818" />
                      <path d="M95.168 106.08C92.48 105.376 90.96 102.848 90.96 99.104C90.96 95.36 92.48 92.832 95.168 92.128V93.6C93.568 94.368 92.768 96.192 92.768 99.104C92.768 102.016 93.568 103.84 95.168 104.608V106.08ZM100.253 104.192C97.5811 104.192 96.1571 103.072 96.1571 101.024C96.1571 99.696 96.7491 98.8 97.9171 98.352V98.32C96.9411 97.904 96.4451 97.104 96.4451 95.968C96.4451 94.016 97.8371 92.928 100.269 92.928C102.685 92.928 104.061 94.016 104.061 95.952C104.061 97.104 103.565 97.904 102.589 98.32V98.352C103.741 98.8 104.349 99.696 104.349 101.024C104.349 103.072 102.925 104.192 100.253 104.192ZM100.237 97.632C101.469 97.632 102.157 97.104 102.157 96.096C102.157 95.088 101.485 94.576 100.237 94.576C99.0211 94.576 98.3331 95.088 98.3331 96.096C98.3331 97.104 99.0211 97.632 100.237 97.632ZM100.237 102.544C101.693 102.544 102.413 102.016 102.413 100.928C102.413 99.824 101.677 99.28 100.237 99.28C98.7971 99.28 98.0611 99.824 98.0611 100.928C98.0611 102.016 98.7811 102.544 100.237 102.544ZM107.447 104C107.607 100.32 109.031 97.264 111.655 94.864H105.863V93.12H113.735V94.912C110.999 97.552 109.655 100.352 109.495 104H107.447ZM119.409 104.192C116.737 104.192 115.313 103.072 115.313 101.024C115.313 99.696 115.905 98.8 117.073 98.352V98.32C116.097 97.904 115.601 97.104 115.601 95.968C115.601 94.016 116.993 92.928 119.425 92.928C121.841 92.928 123.217 94.016 123.217 95.952C123.217 97.104 122.721 97.904 121.745 98.32V98.352C122.897 98.8 123.505 99.696 123.505 101.024C123.505 103.072 122.081 104.192 119.409 104.192ZM119.393 97.632C120.625 97.632 121.313 97.104 121.313 96.096C121.313 95.088 120.641 94.576 119.393 94.576C118.177 94.576 117.489 95.088 117.489 96.096C117.489 97.104 118.177 97.632 119.393 97.632ZM119.393 102.544C120.849 102.544 121.569 102.016 121.569 100.928C121.569 99.824 120.833 99.28 119.393 99.28C117.953 99.28 117.217 99.824 117.217 100.928C117.217 102.016 117.937 102.544 119.393 102.544ZM125.916 104V102.304H128.556V95.536C127.628 95.968 126.604 96.064 125.596 96.08V94.528C127.052 94.48 127.98 94.08 128.636 93.12H130.476V102.304H133.1V104H125.916ZM138.662 104.192C136.15 104.192 134.774 102.944 134.774 100.512V96.672C134.774 94.208 136.15 92.928 138.726 92.928C141.11 92.928 142.326 94.016 142.406 95.984H140.55C140.47 95.12 139.878 94.592 138.71 94.592C137.35 94.592 136.694 95.312 136.694 96.752V98.032C137.334 97.344 138.166 97.024 139.254 97.024C141.334 97.024 142.518 98.24 142.518 100.512C142.518 102.912 141.222 104.192 138.662 104.192ZM138.678 102.528C139.974 102.528 140.582 101.824 140.582 100.56C140.582 99.344 140.006 98.688 138.822 98.688C137.814 98.688 137.11 99.168 136.694 100.128V100.432C136.694 101.824 137.366 102.528 138.678 102.528ZM143.632 106.08V104.608C145.232 103.84 146.032 102.016 146.032 99.104C146.032 96.192 145.232 94.368 143.632 93.6V92.128C146.32 92.832 147.84 95.36 147.84 99.104C147.84 102.848 146.32 105.376 143.632 106.08Z" fill="#9E9E9E" />
                    </g>
                    <defs>
                      <filter id="filter0_dd_389_46231" x="-11.4375" y="60.6406" width="414.875" height="341.202" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="2.17969" operator="erode" in="SourceAlpha" result="effect1_dropShadow_389_46231" />
                        <feOffset dy="4.35938" />
                        <feGaussianBlur stdDeviation="3.26953" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.06 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_389_46231" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="4.35938" operator="erode" in="SourceAlpha" result="effect2_dropShadow_389_46231" />
                        <feOffset dy="13.0781" />
                        <feGaussianBlur stdDeviation="10.8984" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.08 0" />
                        <feBlend mode="normal" in2="effect1_dropShadow_389_46231" result="effect2_dropShadow_389_46231" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_389_46231" result="shape" />
                      </filter>
                      <clipPath id="clip0_389_46231">
                        <rect width="400" height="400" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-5c484e99 e-con-full e-flex e-con e-child" data-id="5c484e99" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-3261b97f elementor-widget__width-inherit elementor-widget-tablet_extra__width-initial elementor-widget elementor-widget-heading" data-id="3261b97f" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <h4 class="elementor-heading-title elementor-size-default">Link transactions to real-world entities</h4>
                </div>
              </div>
              <div class="elementor-element elementor-element-37d7ffdf elementor-widget elementor-widget-heading" data-id="37d7ffdf" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <p class="elementor-heading-title elementor-size-default">Link pseudonymous blockchain transactions to real-world entities—identifying the organizations and individuals behind the wallets.
                    <br>
                    <br>
                    Receive detailed reports with clear visualizations that show fund flows and connections, giving you the evidence to support your case.
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-7b701178 e-con-full e-flex e-con e-child" data-id="7b701178" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-element elementor-element-3c88eef e-con-full e-flex e-con e-child" data-id="3c88eef" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-288f0b1d elementor-widget__width-inherit elementor-widget-tablet_extra__width-initial elementor-widget elementor-widget-heading" data-id="288f0b1d" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <h4 class="elementor-heading-title elementor-size-default">Get assisted with recovery of lost crypto assets</h4>
                </div>
              </div>
              <div class="elementor-element elementor-element-54b41f65 elementor-widget elementor-widget-heading" data-id="54b41f65" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
                <div class="elementor-widget-container">
                  <p class="elementor-heading-title elementor-size-default">Crystal's team can assist you along the full asset recovery process.<br>
                    <br> Get support with the initial tracing and suspect attribution, as well as coordinating with exchanges and law enforcement agencies to freeze and recover stolen funds.
                  </p>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-2f054231 e-con-full e-flex e-con e-child" data-id="2f054231" data-element_type="container" data-e-type="container">
              <div class="elementor-element elementor-element-4e59e02e elementor-widget elementor-widget-html" data-id="4e59e02e" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
                <div class="elementor-widget-container">
                  <svg xmlns="http://www.w3.org/2000/svg" width="450" viewBox="0 0 400 400" fill="none">
                    <g clip-path="url(#clip0_389_46700)">
                      <g filter="url(#filter0_dd_389_46700)">
                        <path d="M16 74.4852C16 62.067 26.067 52 38.4852 52H374.515C386.933 52 397 62.067 397 74.4852V288.515C397 300.933 386.933 311 374.515 311H38.4852C26.067 311 16 300.933 16 288.515V74.4852Z" fill="white" />
                        <path d="M38.4854 52.5625H374.515C386.622 52.5625 396.438 62.3776 396.438 74.4854V288.515C396.438 300.622 386.622 310.438 374.515 310.438H38.4854C26.3776 310.438 16.5625 300.622 16.5625 288.515V74.4854C16.5625 62.3776 26.3776 52.5625 38.4854 52.5625Z" stroke="#ECEFF3" stroke-width="1.12426" />
                      </g>
                      <circle cx="70" cy="179" r="22.9" fill="white" stroke="#FFCE00" stroke-width="2.2" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M70.3701 173.37C69.2284 173.37 68.391 174.235 68.391 175.196V177.198C68.391 177.571 68.0957 177.873 67.7313 177.873C67.367 177.873 67.0717 177.571 67.0717 177.198V175.196C67.0717 173.393 68.5972 172.019 70.3701 172.019C72.1431 172.019 73.6686 173.393 73.6686 175.196V177.198C73.6686 177.571 73.3732 177.873 73.0089 177.873C72.6445 177.873 72.3492 177.571 72.3492 177.198V175.196C72.3492 174.235 71.5119 173.37 70.3701 173.37Z" fill="#303A4C" />
                      <path d="M76.5273 176.297C76.7896 176.297 77.0381 176.417 77.2051 176.624C77.3721 176.832 77.4404 177.105 77.3906 177.369L76.998 179.443C76.135 178.658 74.9998 178.18 73.7549 178.18C71.055 178.18 68.8654 180.421 68.8652 183.186C68.8652 183.943 69.0304 184.661 69.3242 185.304H65.5742C65.1528 185.304 64.79 184.998 64.71 184.575L63.3496 177.369C63.2998 177.105 63.3671 176.832 63.5342 176.624C63.7013 176.417 63.9504 176.297 64.2129 176.297H76.5273Z" fill="#303A4C" />
                      <path d="M73.7545 179.335C75.8312 179.335 77.5151 181.059 77.5153 183.186C77.5153 185.313 75.8313 187.037 73.7545 187.037C71.6776 187.037 69.9938 185.313 69.9938 183.186C69.994 181.059 71.6777 179.335 73.7545 179.335ZM75.6041 181.292C75.4132 181.097 75.1036 181.097 74.9127 181.292L73.7535 182.478L72.5953 181.291C72.4045 181.097 72.0957 181.097 71.9049 181.291C71.714 181.487 71.714 181.804 71.9049 181.999L73.0621 183.185L71.9039 184.372C71.7132 184.568 71.7134 184.885 71.9039 185.08C72.0948 185.276 72.4044 185.276 72.5953 185.08L73.7535 183.893L74.9127 185.08C75.1036 185.276 75.4132 185.276 75.6041 185.08C75.795 184.885 75.795 184.568 75.6041 184.372L74.4449 183.186L75.6041 182C75.795 181.805 75.7949 181.488 75.6041 181.292Z" fill="#303A4C" />
                      <circle cx="207" cy="179" r="22.9" fill="white" stroke="#FF4C4D" stroke-width="2.2" />
                      <path d="M199.634 176.726C199.773 176.303 199.95 175.886 200.166 175.479C202.229 171.586 207.058 170.103 210.951 172.166C212.849 173.172 214.174 174.835 214.795 176.726M199.658 181.772C200.288 183.635 201.604 185.27 203.479 186.264C207.372 188.327 212.201 186.844 214.264 182.951C214.479 182.545 214.656 182.13 214.795 181.708" stroke="#303A4C" stroke-width="2.20788" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M211 172.374L208.914 176.312M204.073 185.445L206.056 181.704" stroke="#303A4C" stroke-width="2.20788" stroke-linecap="square" stroke-linejoin="round" />
                      <mask id="path-10-inside-1_389_46700" fill="white">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M198.696 176.318C198.087 176.318 197.592 176.812 197.592 177.422V180.735C197.592 181.345 198.087 181.839 198.696 181.839H215.418C216.028 181.839 216.522 181.345 216.522 180.735V177.422C216.522 176.812 216.028 176.318 215.418 176.318H198.696ZM208.895 178.699C208.917 178.73 208.933 178.767 208.943 178.808H209.606C209.593 178.687 209.558 178.576 209.5 178.475C209.441 178.373 209.365 178.286 209.27 178.212C209.176 178.137 209.067 178.08 208.943 178.04C208.821 177.999 208.688 177.979 208.545 177.979C208.382 177.979 208.23 178.006 208.088 178.061C207.946 178.115 207.82 178.196 207.712 178.303C207.604 178.409 207.519 178.539 207.457 178.693C207.397 178.847 207.367 179.024 207.367 179.223C207.367 179.478 207.416 179.697 207.515 179.882C207.615 180.066 207.754 180.209 207.931 180.308C208.109 180.408 208.315 180.458 208.55 180.458C208.76 180.458 208.947 180.417 209.11 180.334C209.273 180.251 209.401 180.132 209.494 179.976C209.587 179.82 209.634 179.632 209.634 179.412V179.077H208.564V179.544H209.002C209 179.611 208.984 179.67 208.953 179.72C208.92 179.774 208.87 179.815 208.803 179.844C208.737 179.873 208.654 179.888 208.555 179.888C208.441 179.888 208.347 179.861 208.271 179.808C208.194 179.754 208.137 179.677 208.098 179.577C208.06 179.476 208.041 179.355 208.041 179.214C208.041 179.074 208.061 178.954 208.101 178.855C208.142 178.756 208.201 178.681 208.278 178.628C208.355 178.575 208.449 178.549 208.559 178.549C208.61 178.549 208.657 178.555 208.699 178.567C208.743 178.578 208.78 178.595 208.813 178.617C208.846 178.639 208.873 178.666 208.895 178.699ZM200.148 178.012V180.425H199.493V178.012H200.148ZM200.724 180.425V178.012H201.379V179.897H202.355V180.425H200.724ZM202.885 178.012V180.425H204.516V179.897H203.54V178.012H202.885ZM205.046 180.425V178.012H206.786V178.54H205.702V178.954H206.696V179.482H205.702V179.897H206.781V180.425H205.046ZM210.757 180.425H210.05L210.847 178.012H211.742L212.539 180.425H211.832L211.693 179.963H210.897L210.757 180.425ZM211.304 178.676L211.545 179.473H211.045L211.285 178.676H211.304ZM213.037 178.012V180.425H214.668V179.897H213.692V178.012H213.037Z" />
                      </mask>
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M198.696 176.318C198.087 176.318 197.592 176.812 197.592 177.422V180.735C197.592 181.345 198.087 181.839 198.696 181.839H215.418C216.028 181.839 216.522 181.345 216.522 180.735V177.422C216.522 176.812 216.028 176.318 215.418 176.318H198.696ZM208.895 178.699C208.917 178.73 208.933 178.767 208.943 178.808H209.606C209.593 178.687 209.558 178.576 209.5 178.475C209.441 178.373 209.365 178.286 209.27 178.212C209.176 178.137 209.067 178.08 208.943 178.04C208.821 177.999 208.688 177.979 208.545 177.979C208.382 177.979 208.23 178.006 208.088 178.061C207.946 178.115 207.82 178.196 207.712 178.303C207.604 178.409 207.519 178.539 207.457 178.693C207.397 178.847 207.367 179.024 207.367 179.223C207.367 179.478 207.416 179.697 207.515 179.882C207.615 180.066 207.754 180.209 207.931 180.308C208.109 180.408 208.315 180.458 208.55 180.458C208.76 180.458 208.947 180.417 209.11 180.334C209.273 180.251 209.401 180.132 209.494 179.976C209.587 179.82 209.634 179.632 209.634 179.412V179.077H208.564V179.544H209.002C209 179.611 208.984 179.67 208.953 179.72C208.92 179.774 208.87 179.815 208.803 179.844C208.737 179.873 208.654 179.888 208.555 179.888C208.441 179.888 208.347 179.861 208.271 179.808C208.194 179.754 208.137 179.677 208.098 179.577C208.06 179.476 208.041 179.355 208.041 179.214C208.041 179.074 208.061 178.954 208.101 178.855C208.142 178.756 208.201 178.681 208.278 178.628C208.355 178.575 208.449 178.549 208.559 178.549C208.61 178.549 208.657 178.555 208.699 178.567C208.743 178.578 208.78 178.595 208.813 178.617C208.846 178.639 208.873 178.666 208.895 178.699ZM200.148 178.012V180.425H199.493V178.012H200.148ZM200.724 180.425V178.012H201.379V179.897H202.355V180.425H200.724ZM202.885 178.012V180.425H204.516V179.897H203.54V178.012H202.885ZM205.046 180.425V178.012H206.786V178.54H205.702V178.954H206.696V179.482H205.702V179.897H206.781V180.425H205.046ZM210.757 180.425H210.05L210.847 178.012H211.742L212.539 180.425H211.832L211.693 179.963H210.897L210.757 180.425ZM211.304 178.676L211.545 179.473H211.045L211.285 178.676H211.304ZM213.037 178.012V180.425H214.668V179.897H213.692V178.012H213.037Z" fill="#303A4C" />
                      <path d="M208.943 178.808L207.871 179.071L208.077 179.912H208.943V178.808ZM208.895 178.699L207.983 179.321L207.991 179.332L208.895 178.699ZM209.606 178.808V179.912H210.83L210.704 178.694L209.606 178.808ZM209.5 178.475L208.542 179.024L208.542 179.024L209.5 178.475ZM209.27 178.212L208.585 179.078L208.593 179.084L209.27 178.212ZM208.943 178.04L208.594 179.087L208.602 179.09L208.943 178.04ZM208.088 178.061L208.481 179.093L208.486 179.091L208.088 178.061ZM207.712 178.303L208.484 179.092L208.487 179.089L207.712 178.303ZM207.457 178.693L206.432 178.285L206.43 178.289L207.457 178.693ZM207.515 179.882L206.542 180.403L206.544 180.407L207.515 179.882ZM207.931 180.308L208.472 179.346L208.472 179.346L207.931 180.308ZM209.11 180.334L209.609 181.319L209.611 181.318L209.11 180.334ZM209.494 179.976L208.546 179.409L208.545 179.411L209.494 179.976ZM209.634 179.077H210.738V177.973H209.634V179.077ZM208.564 179.077V177.973H207.46V179.077H208.564ZM208.564 179.544H207.46V180.648H208.564V179.544ZM209.002 179.544L210.106 179.572L210.134 178.44H209.002V179.544ZM208.953 179.72L209.892 180.3L209.892 180.3L208.953 179.72ZM208.803 179.844L208.363 178.832L208.358 178.834L208.803 179.844ZM208.271 179.808L207.637 180.711L207.637 180.712L208.271 179.808ZM208.098 179.577L209.129 179.182V179.182L208.098 179.577ZM208.101 178.855L207.08 178.434L207.078 178.441L208.101 178.855ZM208.278 178.628L207.659 177.714L207.655 177.717L208.278 178.628ZM208.699 178.567L208.404 179.63L208.416 179.634L208.427 179.637L208.699 178.567ZM208.813 178.617L208.175 179.519L208.188 179.527L208.2 179.536L208.813 178.617ZM200.148 180.425V181.529H201.252V180.425H200.148ZM200.148 178.012H201.252V176.908H200.148V178.012ZM199.493 180.425H198.389V181.529H199.493V180.425ZM199.493 178.012V176.908H198.389V178.012H199.493ZM200.724 178.012V176.908H199.62V178.012H200.724ZM200.724 180.425H199.62V181.529H200.724V180.425ZM201.379 178.012H202.483V176.908H201.379V178.012ZM201.379 179.897H200.275V181.001H201.379V179.897ZM202.355 179.897H203.459V178.793H202.355V179.897ZM202.355 180.425V181.529H203.459V180.425H202.355ZM202.885 180.425H201.781V181.529H202.885V180.425ZM202.885 178.012V176.908H201.781V178.012H202.885ZM204.516 180.425V181.529H205.62V180.425H204.516ZM204.516 179.897H205.62V178.793H204.516V179.897ZM203.54 179.897H202.436V181.001H203.54V179.897ZM203.54 178.012H204.644V176.908H203.54V178.012ZM205.046 178.012V176.908H203.942V178.012H205.046ZM205.046 180.425H203.942V181.529H205.046V180.425ZM206.786 178.012H207.89V176.908H206.786V178.012ZM206.786 178.54V179.644H207.89V178.54H206.786ZM205.702 178.54V177.436H204.598V178.54H205.702ZM205.702 178.954H204.598V180.058H205.702V178.954ZM206.696 178.954H207.8V177.85H206.696V178.954ZM206.696 179.482V180.586H207.8V179.482H206.696ZM205.702 179.482V178.378H204.598V179.482H205.702ZM205.702 179.897H204.598V181.001H205.702V179.897ZM206.781 179.897H207.885V178.793H206.781V179.897ZM206.781 180.425V181.529H207.885V180.425H206.781ZM210.05 180.425L209.002 180.079L208.523 181.529H210.05V180.425ZM210.757 180.425V181.529H211.577L211.814 180.744L210.757 180.425ZM210.847 178.012V176.908H210.049L209.799 177.666L210.847 178.012ZM211.742 178.012L212.791 177.666L212.541 176.908H211.742V178.012ZM212.539 180.425V181.529H214.066L213.587 180.079L212.539 180.425ZM211.832 180.425L210.775 180.744L211.012 181.529H211.832V180.425ZM211.693 179.963L212.749 179.644L212.512 178.859H211.693V179.963ZM210.897 179.963V178.859H210.077L209.84 179.644L210.897 179.963ZM211.545 179.473V180.577H213.031L212.601 179.154L211.545 179.473ZM211.304 178.676L212.361 178.357L212.124 177.572H211.304V178.676ZM211.045 179.473L209.988 179.154L209.558 180.577H211.045V179.473ZM211.285 178.676V177.572H210.465L210.228 178.357L211.285 178.676ZM213.037 180.425H211.933V181.529H213.037V180.425ZM213.037 178.012V176.908H211.933V178.012H213.037ZM214.668 180.425V181.529H215.772V180.425H214.668ZM214.668 179.897H215.772V178.793H214.668V179.897ZM213.692 179.897H212.588V181.001H213.692V179.897ZM213.692 178.012H214.796V176.908H213.692V178.012ZM197.592 177.422H198.696V177.422V176.318V175.214C197.477 175.214 196.488 176.202 196.488 177.422H197.592ZM197.592 180.735H198.696V177.422H197.592H196.488V180.735H197.592ZM198.696 181.839V180.735H198.696H197.592H196.488C196.488 181.954 197.477 182.943 198.696 182.943V181.839ZM215.418 181.839V180.735H198.696V181.839V182.943H215.418V181.839ZM216.522 180.735H215.418V180.735V181.839V182.943C216.637 182.943 217.626 181.954 217.626 180.735H216.522ZM216.522 177.422H215.418V180.735H216.522H217.626V177.422H216.522ZM215.418 176.318V177.422V177.422H216.522H217.626C217.626 176.202 216.637 175.214 215.418 175.214V176.318ZM198.696 176.318V177.422H215.418V176.318V175.214H198.696V176.318ZM208.943 178.808L210.016 178.545C209.977 178.387 209.908 178.221 209.799 178.066L208.895 178.699L207.991 179.332C207.926 179.239 207.89 179.147 207.871 179.071L208.943 178.808ZM209.606 178.808V177.704H208.943V178.808V179.912H209.606V178.808ZM209.5 178.475L208.542 179.024C208.532 179.007 208.524 178.988 208.518 178.969C208.512 178.95 208.509 178.934 208.508 178.922L209.606 178.808L210.704 178.694C210.676 178.426 210.595 178.166 210.457 177.925L209.5 178.475ZM209.27 178.212L208.593 179.084C208.586 179.079 208.577 179.071 208.568 179.06C208.558 179.049 208.549 179.036 208.542 179.024L209.5 178.475L210.457 177.925C210.325 177.696 210.152 177.5 209.947 177.34L209.27 178.212ZM208.943 178.04L208.602 179.09C208.607 179.091 208.607 179.092 208.603 179.09C208.598 179.087 208.592 179.083 208.585 179.078L209.27 178.212L209.955 177.346C209.75 177.184 209.523 177.067 209.284 176.99L208.943 178.04ZM208.545 177.979V179.083C208.564 179.083 208.577 179.084 208.584 179.085C208.588 179.086 208.59 179.086 208.592 179.087C208.593 179.087 208.594 179.087 208.594 179.087L208.943 178.04L209.292 176.993C209.046 176.91 208.794 176.875 208.545 176.875V177.979ZM208.088 178.061L208.486 179.091C208.493 179.088 208.509 179.083 208.545 179.083V177.979V176.875C208.255 176.875 207.967 176.924 207.69 177.032L208.088 178.061ZM207.712 178.303L208.487 179.089C208.488 179.088 208.487 179.089 208.484 179.091C208.481 179.093 208.48 179.093 208.481 179.093L208.088 178.061L207.695 177.03C207.41 177.138 207.154 177.302 206.937 177.516L207.712 178.303ZM207.457 178.693L208.483 179.101C208.488 179.088 208.492 179.083 208.491 179.083C208.491 179.084 208.489 179.087 208.484 179.092L207.712 178.303L206.94 177.514C206.711 177.737 206.545 178.001 206.432 178.285L207.457 178.693ZM207.367 179.223H208.471C208.471 179.134 208.484 179.098 208.485 179.096L207.457 178.693L206.43 178.289C206.31 178.595 206.263 178.913 206.263 179.223H207.367ZM207.515 179.882L208.488 179.36C208.492 179.367 208.471 179.334 208.471 179.223H207.367H206.263C206.263 179.621 206.341 180.027 206.542 180.403L207.515 179.882ZM207.931 180.308L208.472 179.346C208.472 179.346 208.473 179.347 208.476 179.349C208.479 179.351 208.482 179.353 208.484 179.356C208.487 179.359 208.489 179.361 208.489 179.362C208.49 179.362 208.489 179.361 208.486 179.357L207.515 179.882L206.544 180.407C206.74 180.769 207.025 181.066 207.39 181.271L207.931 180.308ZM208.55 180.458V179.354C208.511 179.354 208.488 179.35 208.479 179.348C208.47 179.345 208.469 179.344 208.472 179.346L207.931 180.308L207.39 181.271C207.757 181.477 208.155 181.562 208.55 181.562V180.458ZM209.11 180.334L208.61 179.35C208.615 179.347 208.616 179.348 208.609 179.349C208.602 179.351 208.583 179.354 208.55 179.354V180.458V181.562C208.907 181.562 209.269 181.491 209.609 181.319L209.11 180.334ZM209.494 179.976L208.545 179.411C208.551 179.402 208.56 179.389 208.575 179.375C208.59 179.361 208.603 179.354 208.608 179.351L209.11 180.334L209.611 181.318C209.957 181.141 210.241 180.878 210.442 180.541L209.494 179.976ZM209.634 179.412H208.53C208.53 179.444 208.527 179.455 208.528 179.452C208.528 179.45 208.529 179.444 208.533 179.437C208.536 179.429 208.54 179.42 208.546 179.409L209.494 179.976L210.441 180.543C210.656 180.183 210.738 179.79 210.738 179.412H209.634ZM209.634 179.077H208.53V179.412H209.634H210.738V179.077H209.634ZM208.564 179.077V180.181H209.634V179.077V177.973H208.564V179.077ZM208.564 179.544H209.668V179.077H208.564H207.46V179.544H208.564ZM209.002 179.544V178.44H208.564V179.544V180.648H209.002V179.544ZM208.953 179.72L209.892 180.3C210.039 180.062 210.1 179.807 210.106 179.572L209.002 179.544L207.899 179.516C207.901 179.414 207.929 179.277 208.014 179.14L208.953 179.72ZM208.803 179.844L209.244 180.856C209.483 180.752 209.723 180.575 209.892 180.3L208.953 179.72L208.014 179.14C208.117 178.973 208.257 178.878 208.363 178.832L208.803 179.844ZM208.555 179.888V180.992C208.752 180.992 208.999 180.964 209.248 180.854L208.803 179.844L208.358 178.834C208.419 178.807 208.469 178.795 208.501 178.789C208.533 178.784 208.552 178.784 208.555 178.784V179.888ZM208.271 179.808L207.637 180.712C207.936 180.921 208.264 180.992 208.555 180.992V179.888V178.784C208.618 178.784 208.758 178.801 208.904 178.904L208.271 179.808ZM208.098 179.577L207.067 179.971C207.172 180.244 207.353 180.513 207.637 180.711L208.271 179.808L208.904 178.904C209.035 178.995 209.102 179.11 209.129 179.182L208.098 179.577ZM208.041 179.214H206.937C206.937 179.45 206.968 179.712 207.067 179.971L208.098 179.577L209.129 179.182C209.141 179.212 209.145 179.232 209.145 179.237C209.146 179.242 209.145 179.235 209.145 179.214H208.041ZM208.101 178.855L207.078 178.441C206.97 178.706 206.937 178.974 206.937 179.214H208.041H209.145C209.145 179.196 209.146 179.193 209.144 179.202C209.143 179.211 209.138 179.235 209.124 179.27L208.101 178.855ZM208.278 178.628L207.655 177.717C207.375 177.908 207.191 178.167 207.08 178.434L208.101 178.855L209.121 179.277C209.093 179.346 209.026 179.453 208.901 179.539L208.278 178.628ZM208.559 178.549V177.445C208.267 177.445 207.949 177.517 207.659 177.714L208.278 178.628L208.896 179.542C208.762 179.633 208.631 179.653 208.559 179.653V178.549ZM208.699 178.567L208.995 177.503C208.842 177.461 208.695 177.445 208.559 177.445V178.549V179.653C208.526 179.653 208.472 179.649 208.404 179.63L208.699 178.567ZM208.813 178.617L209.45 177.716C209.294 177.606 209.129 177.537 208.972 177.497L208.699 178.567L208.427 179.637C208.356 179.618 208.267 179.583 208.175 179.519L208.813 178.617ZM208.895 178.699L209.807 178.076C209.703 177.925 209.574 177.798 209.425 177.699L208.813 178.617L208.2 179.536C208.117 179.481 208.043 179.408 207.983 179.321L208.895 178.699ZM200.148 180.425H201.252V178.012H200.148H199.044V180.425H200.148ZM199.493 180.425V181.529H200.148V180.425V179.321H199.493V180.425ZM199.493 178.012H198.389V180.425H199.493H200.597V178.012H199.493ZM200.148 178.012V176.908H199.493V178.012V179.116H200.148V178.012ZM200.724 178.012H199.62V180.425H200.724H201.828V178.012H200.724ZM201.379 178.012V176.908H200.724V178.012V179.116H201.379V178.012ZM201.379 179.897H202.483V178.012H201.379H200.275V179.897H201.379ZM202.355 179.897V178.793H201.379V179.897V181.001H202.355V179.897ZM202.355 180.425H203.459V179.897H202.355H201.251V180.425H202.355ZM200.724 180.425V181.529H202.355V180.425V179.321H200.724V180.425ZM202.885 180.425H203.989V178.012H202.885H201.781V180.425H202.885ZM204.516 180.425V179.321H202.885V180.425V181.529H204.516V180.425ZM204.516 179.897H203.412V180.425H204.516H205.62V179.897H204.516ZM203.54 179.897V181.001H204.516V179.897V178.793H203.54V179.897ZM203.54 178.012H202.436V179.897H203.54H204.644V178.012H203.54ZM202.885 178.012V179.116H203.54V178.012V176.908H202.885V178.012ZM205.046 178.012H203.942V180.425H205.046H206.15V178.012H205.046ZM206.786 178.012V176.908H205.046V178.012V179.116H206.786V178.012ZM206.786 178.54H207.89V178.012H206.786H205.682V178.54H206.786ZM205.702 178.54V179.644H206.786V178.54V177.436H205.702V178.54ZM205.702 178.954H206.805V178.54H205.702H204.598V178.954H205.702ZM206.696 178.954V177.85H205.702V178.954V180.058H206.696V178.954ZM206.696 179.482H207.8V178.954H206.696H205.592V179.482H206.696ZM205.702 179.482V180.586H206.696V179.482V178.378H205.702V179.482ZM205.702 179.897H206.805V179.482H205.702H204.598V179.897H205.702ZM206.781 179.897V178.793H205.702V179.897V181.001H206.781V179.897ZM206.781 180.425H207.885V179.897H206.781H205.677V180.425H206.781ZM205.046 180.425V181.529H206.781V180.425V179.321H205.046V180.425ZM210.05 180.425V181.529H210.757V180.425V179.321H210.05V180.425ZM210.847 178.012L209.799 177.666L209.002 180.079L210.05 180.425L211.099 180.771L211.895 178.358L210.847 178.012ZM211.742 178.012V176.908H210.847V178.012V179.116H211.742V178.012ZM212.539 180.425L213.587 180.079L212.791 177.666L211.742 178.012L210.694 178.358L211.491 180.771L212.539 180.425ZM211.832 180.425V181.529H212.539V180.425V179.321H211.832V180.425ZM211.693 179.963L210.636 180.282L210.775 180.744L211.832 180.425L212.889 180.106L212.749 179.644L211.693 179.963ZM210.897 179.963V181.067H211.693V179.963V178.859H210.897V179.963ZM210.757 180.425L211.814 180.744L211.954 180.282L210.897 179.963L209.84 179.644L209.7 180.106L210.757 180.425ZM211.545 179.473L212.601 179.154L212.361 178.357L211.304 178.676L210.247 178.995L210.488 179.792L211.545 179.473ZM211.045 179.473V180.577H211.545V179.473V178.369H211.045V179.473ZM211.285 178.676L210.228 178.357L209.988 179.154L211.045 179.473L212.102 179.792L212.342 178.995L211.285 178.676ZM211.304 178.676V177.572H211.285V178.676V179.78H211.304V178.676ZM213.037 180.425H214.141V178.012H213.037H211.933V180.425H213.037ZM214.668 180.425V179.321H213.037V180.425V181.529H214.668V180.425ZM214.668 179.897H213.564V180.425H214.668H215.772V179.897H214.668ZM213.692 179.897V181.001H214.668V179.897V178.793H213.692V179.897ZM213.692 178.012H212.588V179.897H213.692H214.796V178.012H213.692ZM213.037 178.012V179.116H213.692V178.012V176.908H213.037V178.012Z" fill="#303A4C" mask="url(#path-10-inside-1_389_46700)" />
                      <circle cx="341" cy="179" r="22.9" fill="white" stroke="#48C695" stroke-width="2.2" />
                      <path d="M36.1849 230.156C34.1569 230.156 33.0779 229.285 33.0779 227.66V227.335H34.1959V227.504C34.1959 228.57 34.8589 229.116 36.1849 229.116C37.4459 229.116 38.1479 228.622 38.1479 227.543C38.1479 226.529 37.5239 226.009 36.1589 226.009H35.1839V224.969H36.1719C37.3289 224.969 37.9399 224.488 37.9399 223.539C37.9399 222.564 37.3029 222.044 36.1589 222.044C34.9629 222.044 34.3129 222.616 34.3129 223.643V223.76H33.2079V223.565C33.2079 221.94 34.2999 221.004 36.1979 221.004C38.0179 221.004 39.0709 221.875 39.0709 223.435C39.0709 224.397 38.6679 225.06 37.8749 225.398V225.424C38.8369 225.749 39.2919 226.464 39.2919 227.582C39.2919 229.311 38.1869 230.156 36.1849 230.156ZM42.2372 230C42.3672 226.971 43.5762 224.345 45.7602 222.252H40.8072V221.16H47.0862V222.291C44.7852 224.501 43.5892 226.958 43.4592 230H42.2372ZM49.0695 230V221.16H50.4605L54.5295 227.881V221.16H55.6605V230H54.5165L50.2005 222.876V230H49.0695ZM59.3578 230L57.0048 223.292H58.2268L59.9948 228.57L61.7628 223.292H62.9458L60.5928 230H59.3578ZM63.5029 230V228.674H64.8289V230H63.5029ZM67.1211 230V228.674H68.4471V230H67.1211ZM70.7392 230V228.674H72.0652V230H70.7392ZM73.7563 230V229.038L78.4883 222.226H73.9903V221.16H79.9573V222.109L75.2383 228.934H80.0613V230H73.7563ZM81.6711 230V221.16H82.8411V228.921H87.1051V230H81.6711ZM88.6708 230V224.228H87.4488V223.292H88.6708V222.603C88.6708 221.199 89.2818 220.51 90.5298 220.51H91.6088V221.472H90.7768C90.0748 221.472 89.8148 221.758 89.8148 222.564V223.292H91.5568V224.228H89.8148V230H88.6708ZM95.3634 230.156C93.2574 230.156 92.1784 229.272 92.1784 227.491H93.3484C93.3484 228.557 94.0374 229.09 95.3764 229.09C96.6634 229.09 97.3134 228.609 97.3134 227.673C97.3134 226.724 96.7414 226.282 95.1164 226.061C93.0884 225.788 92.3344 225.099 92.3344 223.578C92.3344 221.888 93.4134 221.004 95.4024 221.004C97.3524 221.004 98.3404 221.862 98.3404 223.591H97.1704C97.1704 222.564 96.5854 222.07 95.3634 222.07C94.1544 222.07 93.4914 222.564 93.4914 223.461C93.4914 224.345 94.0374 224.761 95.5324 224.956C97.6644 225.229 98.4704 225.957 98.4704 227.569C98.4704 229.298 97.4304 230.156 95.3634 230.156ZM100.155 230V221.16H103.483C105.55 221.16 106.434 221.979 106.434 223.877C106.434 225.775 105.55 226.581 103.483 226.581H101.325V230H100.155ZM101.325 225.515H103.405C104.77 225.515 105.264 225.06 105.264 223.877C105.264 222.694 104.77 222.226 103.405 222.226H101.325V225.515Z" fill="#0052CC" />
                      <path d="M306.262 230.156C303.961 230.156 302.83 228.973 302.83 226.633V224.527C302.83 222.187 303.961 221.004 306.262 221.004C308.563 221.004 309.694 222.187 309.694 224.527V226.633C309.694 228.973 308.563 230.156 306.262 230.156ZM306.262 229.09C307.822 229.09 308.524 228.323 308.524 226.633V224.527C308.524 222.837 307.822 222.07 306.262 222.07C304.702 222.07 304 222.837 304 224.527V226.633C304 228.323 304.702 229.09 306.262 229.09ZM310.569 230L312.922 226.464L310.712 223.292H312.103L313.806 225.749L315.405 223.292H316.679L314.443 226.659L316.77 230H315.379L313.559 227.361L311.843 230H310.569ZM319.774 230.156C318.396 230.156 317.538 229.415 317.538 228.102C317.538 226.763 318.422 226.009 320.307 226.009H321.919V225.645C321.919 224.605 321.438 224.124 320.398 224.124C319.449 224.124 318.89 224.514 318.851 225.333H317.733C317.85 223.877 318.76 223.136 320.437 223.136C322.205 223.136 323.063 223.955 323.063 225.619V230H322.088L322.049 229.09C321.503 229.779 320.749 230.156 319.774 230.156ZM319.943 229.168C320.84 229.168 321.516 228.726 321.919 227.907V226.958H320.346C319.176 226.958 318.682 227.322 318.682 228.076C318.682 228.778 319.098 229.168 319.943 229.168ZM326.184 230C326.314 226.971 327.523 224.345 329.707 222.252H324.754V221.16H331.033V222.291C328.732 224.501 327.536 226.958 327.406 230H326.184ZM335.772 230.156C333.744 230.156 332.665 229.285 332.665 227.66V227.335H333.783V227.504C333.783 228.57 334.446 229.116 335.772 229.116C337.033 229.116 337.735 228.622 337.735 227.543C337.735 226.529 337.111 226.009 335.746 226.009H334.771V224.969H335.759C336.916 224.969 337.527 224.488 337.527 223.539C337.527 222.564 336.89 222.044 335.746 222.044C334.55 222.044 333.9 222.616 333.9 223.643V223.76H332.795V223.565C332.795 221.94 333.887 221.004 335.785 221.004C337.605 221.004 338.658 221.875 338.658 223.435C338.658 224.397 338.255 225.06 337.462 225.398V225.424C338.424 225.749 338.879 226.464 338.879 227.582C338.879 229.311 337.774 230.156 335.772 230.156ZM340.784 230V228.674H342.11V230H340.784ZM344.402 230V228.674H345.728V230H344.402ZM348.02 230V228.674H349.346V230H348.02ZM355.617 230V227.972H351.067V226.867L355.461 221.16H356.761V226.932H357.801V227.972H356.761V230H355.617ZM352.354 226.932H355.617V222.642L352.354 226.932ZM361.123 230.156C359.745 230.156 358.887 229.415 358.887 228.102C358.887 226.763 359.771 226.009 361.656 226.009H363.268V225.645C363.268 224.605 362.787 224.124 361.747 224.124C360.798 224.124 360.239 224.514 360.2 225.333H359.082C359.199 223.877 360.109 223.136 361.786 223.136C363.554 223.136 364.412 223.955 364.412 225.619V230H363.437L363.398 229.09C362.852 229.779 362.098 230.156 361.123 230.156ZM361.292 229.168C362.189 229.168 362.865 228.726 363.268 227.907V226.958H361.695C360.525 226.958 360.031 227.322 360.031 228.076C360.031 228.778 360.447 229.168 361.292 229.168ZM369.3 230.156C367.272 230.156 366.193 229.285 366.193 227.66V227.335H367.311V227.504C367.311 228.57 367.974 229.116 369.3 229.116C370.561 229.116 371.263 228.622 371.263 227.543C371.263 226.529 370.639 226.009 369.274 226.009H368.299V224.969H369.287C370.444 224.969 371.055 224.488 371.055 223.539C371.055 222.564 370.418 222.044 369.274 222.044C368.078 222.044 367.428 222.616 367.428 223.643V223.76H366.323V223.565C366.323 221.94 367.415 221.004 369.313 221.004C371.133 221.004 372.186 221.875 372.186 223.435C372.186 224.397 371.783 225.06 370.99 225.398V225.424C371.952 225.749 372.407 226.464 372.407 227.582C372.407 229.311 371.302 230.156 369.3 230.156ZM377.081 230.156C375.105 230.156 374.039 229.129 374.039 227.218V223.942C374.039 222.031 375.105 221.004 377.081 221.004C379.057 221.004 380.123 222.031 380.123 223.942V227.218C380.123 229.129 379.057 230.156 377.081 230.156ZM377.081 229.116C378.355 229.116 378.979 228.466 378.979 227.14V224.02C378.979 222.694 378.355 222.044 377.081 222.044C375.807 222.044 375.183 222.694 375.183 224.02V227.14C375.183 228.466 375.807 229.116 377.081 229.116Z" fill="#0052CC" />
                      <path d="M170.472 230V221.16H173.865C175.88 221.16 176.712 221.927 176.712 223.786C176.712 225.294 176.166 226.087 174.879 226.334L177.037 230H175.685L173.579 226.412H171.642V230H170.472ZM171.642 225.346H173.761C175.087 225.346 175.542 224.917 175.542 223.786C175.542 222.655 175.087 222.226 173.761 222.226H171.642V225.346ZM181.219 230.156C179.334 230.156 178.307 229.155 178.307 227.309V225.983C178.307 224.137 179.308 223.136 181.141 223.136C182.974 223.136 183.975 224.137 183.975 225.983V226.958H179.451V227.257C179.451 228.57 179.997 229.168 181.193 229.168C182.207 229.168 182.74 228.726 182.818 227.998H183.923C183.832 229.428 182.831 230.156 181.219 230.156ZM179.451 226.009H182.87C182.87 224.722 182.337 224.124 181.167 224.124C179.984 224.124 179.451 224.722 179.451 226.009ZM185.767 232.366V223.292H186.742L186.781 224.358C187.353 223.513 188.068 223.136 189.043 223.136C190.603 223.136 191.513 224.098 191.513 225.931V227.361C191.513 229.194 190.603 230.156 189.043 230.156C188.146 230.156 187.457 229.831 186.911 229.116V232.366H185.767ZM188.9 229.155C189.823 229.155 190.369 228.518 190.369 227.322V225.97C190.369 224.774 189.823 224.137 188.9 224.137C188.042 224.137 187.353 224.696 186.911 225.658V227.634C187.353 228.596 188.042 229.155 188.9 229.155ZM195.894 230.156C193.996 230.156 192.995 229.142 192.995 227.192V226.1C192.995 224.15 193.996 223.136 195.894 223.136C197.792 223.136 198.793 224.15 198.793 226.1V227.192C198.793 229.142 197.792 230.156 195.894 230.156ZM195.894 229.155C197.077 229.155 197.649 228.505 197.649 227.153V226.126C197.649 224.774 197.077 224.137 195.894 224.137C194.711 224.137 194.139 224.774 194.139 226.126V227.153C194.139 228.505 194.711 229.155 195.894 229.155ZM200.608 230V223.292H201.583L201.635 224.54C201.973 223.591 202.584 223.162 203.559 223.162H204.014V224.293H203.676C202.584 224.293 201.973 224.852 201.752 226.139V230H200.608ZM207.474 230C206.187 230 205.641 229.376 205.641 227.907V224.228H204.484V223.292H205.667L205.758 221.524H206.785V223.292H208.436V224.228H206.785V227.92C206.785 228.791 206.98 229.012 207.747 229.012H208.514V230H207.474ZM212.424 230.156C210.539 230.156 209.512 229.155 209.512 227.309V225.983C209.512 224.137 210.513 223.136 212.346 223.136C214.179 223.136 215.18 224.137 215.18 225.983V226.958H210.656V227.257C210.656 228.57 211.202 229.168 212.398 229.168C213.412 229.168 213.945 228.726 214.023 227.998H215.128C215.037 229.428 214.036 230.156 212.424 230.156ZM210.656 226.009H214.075C214.075 224.722 213.542 224.124 212.372 224.124C211.189 224.124 210.656 224.722 210.656 226.009ZM219.117 230.156C217.557 230.156 216.647 229.194 216.647 227.361V225.931C216.647 224.098 217.557 223.136 219.117 223.136C220.014 223.136 220.703 223.461 221.249 224.176V220.51H222.393V230H221.418L221.379 228.934C220.807 229.779 220.092 230.156 219.117 230.156ZM219.26 229.155C220.118 229.155 220.807 228.596 221.249 227.634V225.658C220.807 224.696 220.118 224.137 219.26 224.137C218.337 224.137 217.791 224.774 217.791 225.97V227.322C217.791 228.518 218.337 229.155 219.26 229.155ZM230.553 230.156C228.668 230.156 227.641 229.155 227.641 227.309V225.983C227.641 224.137 228.642 223.136 230.475 223.136C232.308 223.136 233.309 224.137 233.309 225.983V226.958H228.785V227.257C228.785 228.57 229.331 229.168 230.527 229.168C231.541 229.168 232.074 228.726 232.152 227.998H233.257C233.166 229.428 232.165 230.156 230.553 230.156ZM228.785 226.009H232.204C232.204 224.722 231.671 224.124 230.501 224.124C229.318 224.124 228.785 224.722 228.785 226.009ZM235.014 230V228.674H236.34V230H235.014ZM238.632 230V228.674H239.958V230H238.632ZM242.25 230V228.674H243.576V230H242.25Z" fill="#0052CC" />
                      <g filter="url(#filter1_dd_389_46700)">
                        <path d="M169 281.61C169 272.989 175.989 266 184.61 266H368.39C377.011 266 384 272.989 384 281.61V338.39C384 347.011 377.011 354 368.39 354H184.61C175.989 354 169 347.011 169 338.39V281.61Z" fill="#19191A" />
                      </g>
                      <path d="M191.336 284.346H198.994V285.774H195.97V294.146H194.36V285.774H191.336V284.346ZM205.907 287.678C206.439 288.21 206.719 289.05 206.719 290.198V294.146H205.207V290.282C205.207 289.61 205.053 289.092 204.759 288.728C204.465 288.378 204.045 288.196 203.485 288.196C202.883 288.196 202.407 288.406 202.071 288.826C201.735 289.246 201.567 289.806 201.567 290.52V294.146H200.055V284.346H201.567V288.014C202.099 287.272 202.855 286.894 203.821 286.894C204.675 286.894 205.375 287.16 205.907 287.678ZM209.508 284.374C209.676 284.542 209.774 284.766 209.774 285.018C209.774 285.284 209.676 285.508 209.508 285.676C209.326 285.844 209.102 285.928 208.85 285.928C208.584 285.928 208.36 285.844 208.192 285.676C208.01 285.508 207.926 285.284 207.926 285.018C207.926 284.766 208.01 284.542 208.192 284.374C208.36 284.206 208.584 284.108 208.85 284.108C209.102 284.108 209.326 284.206 209.508 284.374ZM208.094 286.978H209.606V294.146H208.094V286.978ZM211.256 288.644C211.55 288.084 211.956 287.664 212.488 287.356C213.02 287.048 213.622 286.894 214.308 286.894C214.994 286.894 215.596 287.034 216.128 287.314C216.66 287.594 217.066 288 217.374 288.504C217.682 289.022 217.836 289.624 217.85 290.31C217.85 290.506 217.836 290.688 217.808 290.884H212.404V290.968C212.432 291.598 212.628 292.088 212.992 292.452C213.342 292.816 213.818 292.998 214.406 292.998C214.868 292.998 215.26 292.9 215.582 292.676C215.89 292.452 216.1 292.144 216.212 291.738H217.724C217.584 292.466 217.234 293.068 216.66 293.53C216.086 294.006 215.372 294.23 214.518 294.23C213.762 294.23 213.118 294.09 212.558 293.782C211.998 293.474 211.578 293.054 211.27 292.494C210.962 291.948 210.822 291.304 210.822 290.576C210.822 289.848 210.962 289.204 211.256 288.644ZM216.31 289.778C216.24 289.26 216.03 288.854 215.68 288.56C215.33 288.266 214.896 288.112 214.364 288.112C213.86 288.112 213.44 288.266 213.076 288.574C212.712 288.882 212.516 289.274 212.46 289.778H216.31ZM219.479 286.978V286.264C219.479 285.634 219.633 285.158 219.969 284.836C220.291 284.514 220.795 284.346 221.481 284.346H222.937V285.676H221.691C221.439 285.676 221.271 285.732 221.159 285.844C221.047 285.956 221.005 286.138 221.005 286.376V286.978H222.923V288.308H221.005V294.146H219.479V288.308H218.233V286.978H219.479Z" fill="white" />
                      <rect x="191" y="307" width="26" height="26" rx="13" fill="#FF4C4D" />
                      <path d="M197.572 322.5L199.93 316.2H201.163L203.512 322.5H202.405L201.811 320.943H199.228L198.643 322.5H197.572ZM199.516 320.061H201.523L200.515 317.316L199.516 320.061ZM204.158 316.2H205.193V319.449L208.082 316.2H209.342L207.029 318.828L209.513 322.5H208.262L206.291 319.62L205.193 320.853V322.5H204.158V316.2Z" fill="white" />
                      <path d="M233.836 309.26C233.38 309.26 232.968 309.34 232.6 309.5C232.232 309.652 231.92 309.88 231.664 310.184C231.408 310.48 231.212 310.844 231.076 311.276C230.94 311.7 230.872 312.18 230.872 312.716C230.872 313.42 230.98 314.032 231.196 314.552C231.42 315.072 231.748 315.472 232.18 315.752C232.62 316.032 233.168 316.172 233.824 316.172C234.2 316.172 234.556 316.14 234.892 316.076C235.228 316.012 235.556 315.932 235.876 315.836V316.772C235.556 316.892 235.224 316.98 234.88 317.036C234.544 317.092 234.14 317.12 233.668 317.12C232.796 317.12 232.068 316.94 231.484 316.58C230.9 316.22 230.46 315.708 230.164 315.044C229.876 314.38 229.732 313.6 229.732 312.704C229.732 312.056 229.82 311.464 229.996 310.928C230.18 310.392 230.444 309.928 230.788 309.536C231.14 309.144 231.572 308.844 232.084 308.636C232.596 308.42 233.184 308.312 233.848 308.312C234.288 308.312 234.712 308.356 235.12 308.444C235.528 308.532 235.892 308.656 236.212 308.816L235.78 309.728C235.516 309.608 235.22 309.5 234.892 309.404C234.572 309.308 234.22 309.26 233.836 309.26ZM240.362 310.448C240.482 310.448 240.61 310.456 240.746 310.472C240.89 310.48 241.014 310.496 241.118 310.52L240.986 311.492C240.882 311.468 240.766 311.448 240.638 311.432C240.518 311.416 240.402 311.408 240.29 311.408C240.042 311.408 239.806 311.46 239.582 311.564C239.358 311.668 239.158 311.816 238.982 312.008C238.806 312.192 238.666 312.416 238.562 312.68C238.466 312.944 238.418 313.24 238.418 313.568V317H237.362V310.568H238.226L238.346 311.744H238.394C238.53 311.504 238.694 311.288 238.886 311.096C239.078 310.896 239.298 310.74 239.546 310.628C239.794 310.508 240.066 310.448 240.362 310.448ZM244.329 310.448C244.881 310.448 245.353 310.568 245.745 310.808C246.145 311.048 246.449 311.388 246.657 311.828C246.873 312.26 246.981 312.768 246.981 313.352V313.988H242.577C242.593 314.716 242.777 315.272 243.129 315.656C243.489 316.032 243.989 316.22 244.629 316.22C245.037 316.22 245.397 316.184 245.709 316.112C246.029 316.032 246.357 315.92 246.693 315.776V316.7C246.365 316.844 246.041 316.948 245.721 317.012C245.401 317.084 245.021 317.12 244.581 317.12C243.973 317.12 243.433 316.996 242.961 316.748C242.497 316.5 242.133 316.132 241.869 315.644C241.613 315.148 241.485 314.544 241.485 313.832C241.485 313.128 241.601 312.524 241.833 312.02C242.073 311.516 242.405 311.128 242.829 310.856C243.261 310.584 243.761 310.448 244.329 310.448ZM244.317 311.312C243.813 311.312 243.413 311.476 243.117 311.804C242.829 312.124 242.657 312.572 242.601 313.148H245.877C245.877 312.78 245.821 312.46 245.709 312.188C245.597 311.916 245.425 311.704 245.193 311.552C244.969 311.392 244.677 311.312 244.317 311.312ZM250.814 310.46C251.598 310.46 252.178 310.632 252.554 310.976C252.93 311.32 253.118 311.868 253.118 312.62V317H252.35L252.146 316.088H252.098C251.914 316.32 251.722 316.516 251.522 316.676C251.33 316.828 251.106 316.94 250.85 317.012C250.602 317.084 250.298 317.12 249.938 317.12C249.554 317.12 249.206 317.052 248.894 316.916C248.59 316.78 248.35 316.572 248.174 316.292C247.998 316.004 247.91 315.644 247.91 315.212C247.91 314.572 248.162 314.08 248.666 313.736C249.17 313.384 249.946 313.192 250.994 313.16L252.086 313.124V312.74C252.086 312.204 251.97 311.832 251.738 311.624C251.506 311.416 251.178 311.312 250.754 311.312C250.418 311.312 250.098 311.364 249.794 311.468C249.49 311.564 249.206 311.676 248.942 311.804L248.618 311.012C248.898 310.86 249.23 310.732 249.614 310.628C249.998 310.516 250.398 310.46 250.814 310.46ZM251.126 313.892C250.326 313.924 249.77 314.052 249.458 314.276C249.154 314.5 249.002 314.816 249.002 315.224C249.002 315.584 249.11 315.848 249.326 316.016C249.55 316.184 249.834 316.268 250.178 316.268C250.722 316.268 251.174 316.12 251.534 315.824C251.894 315.52 252.074 315.056 252.074 314.432V313.856L251.126 313.892ZM257.013 316.256C257.173 316.256 257.337 316.244 257.505 316.22C257.673 316.188 257.809 316.156 257.913 316.124V316.928C257.801 316.984 257.641 317.028 257.433 317.06C257.225 317.1 257.025 317.12 256.833 317.12C256.497 317.12 256.185 317.064 255.897 316.952C255.617 316.832 255.389 316.628 255.213 316.34C255.037 316.052 254.949 315.648 254.949 315.128V311.384H254.037V310.88L254.961 310.46L255.381 309.092H256.005V310.568H257.865V311.384H256.005V315.104C256.005 315.496 256.097 315.788 256.281 315.98C256.473 316.164 256.717 316.256 257.013 316.256ZM261.445 310.448C261.997 310.448 262.469 310.568 262.861 310.808C263.261 311.048 263.565 311.388 263.773 311.828C263.989 312.26 264.097 312.768 264.097 313.352V313.988H259.693C259.709 314.716 259.893 315.272 260.245 315.656C260.605 316.032 261.105 316.22 261.745 316.22C262.153 316.22 262.513 316.184 262.825 316.112C263.145 316.032 263.473 315.92 263.809 315.776V316.7C263.481 316.844 263.157 316.948 262.837 317.012C262.517 317.084 262.137 317.12 261.697 317.12C261.089 317.12 260.549 316.996 260.077 316.748C259.613 316.5 259.249 316.132 258.985 315.644C258.729 315.148 258.601 314.544 258.601 313.832C258.601 313.128 258.717 312.524 258.949 312.02C259.189 311.516 259.521 311.128 259.945 310.856C260.377 310.584 260.877 310.448 261.445 310.448ZM261.433 311.312C260.929 311.312 260.529 311.476 260.233 311.804C259.945 312.124 259.773 312.572 259.717 313.148H262.993C262.993 312.78 262.937 312.46 262.825 312.188C262.713 311.916 262.541 311.704 262.309 311.552C262.085 311.392 261.793 311.312 261.433 311.312ZM267.774 317.12C266.974 317.12 266.334 316.844 265.854 316.292C265.374 315.732 265.134 314.9 265.134 313.796C265.134 312.692 265.374 311.86 265.854 311.3C266.342 310.732 266.986 310.448 267.786 310.448C268.122 310.448 268.414 310.492 268.662 310.58C268.91 310.66 269.126 310.772 269.31 310.916C269.494 311.06 269.65 311.22 269.778 311.396H269.85C269.842 311.292 269.826 311.14 269.802 310.94C269.786 310.732 269.778 310.568 269.778 310.448V307.88H270.834V317H269.982L269.826 316.136H269.778C269.65 316.32 269.494 316.488 269.31 316.64C269.126 316.784 268.906 316.9 268.65 316.988C268.402 317.076 268.11 317.12 267.774 317.12ZM267.942 316.244C268.622 316.244 269.098 316.06 269.37 315.692C269.65 315.316 269.79 314.752 269.79 314V313.808C269.79 313.008 269.658 312.396 269.394 311.972C269.13 311.54 268.642 311.324 267.93 311.324C267.362 311.324 266.934 311.552 266.646 312.008C266.366 312.456 266.226 313.06 266.226 313.82C266.226 314.588 266.366 315.184 266.646 315.608C266.934 316.032 267.366 316.244 267.942 316.244ZM276.57 310.1C276.57 310.372 276.562 310.628 276.546 310.868C276.538 311.1 276.526 311.284 276.51 311.42H276.57C276.754 311.148 277.006 310.92 277.326 310.736C277.646 310.552 278.058 310.46 278.562 310.46C279.362 310.46 280.002 310.74 280.482 311.3C280.97 311.852 281.214 312.68 281.214 313.784C281.214 314.52 281.102 315.136 280.878 315.632C280.662 316.128 280.354 316.5 279.954 316.748C279.554 316.996 279.09 317.12 278.562 317.12C278.058 317.12 277.646 317.028 277.326 316.844C277.006 316.66 276.754 316.44 276.57 316.184H276.486L276.27 317H275.514V307.88H276.57V310.1ZM278.382 311.336C277.926 311.336 277.566 311.424 277.302 311.6C277.038 311.768 276.85 312.032 276.738 312.392C276.626 312.744 276.57 313.196 276.57 313.748V313.796C276.57 314.588 276.698 315.196 276.954 315.62C277.218 316.036 277.702 316.244 278.406 316.244C278.982 316.244 279.41 316.032 279.69 315.608C279.978 315.184 280.122 314.572 280.122 313.772C280.122 312.964 279.978 312.356 279.69 311.948C279.41 311.54 278.974 311.336 278.382 311.336ZM281.415 310.568H282.543L283.935 314.228C284.015 314.444 284.087 314.652 284.151 314.852C284.223 315.052 284.287 315.248 284.343 315.44C284.399 315.624 284.443 315.804 284.475 315.98H284.523C284.571 315.78 284.647 315.52 284.751 315.2C284.855 314.872 284.963 314.544 285.075 314.216L286.383 310.568H287.523L284.751 317.888C284.599 318.288 284.419 318.636 284.211 318.932C284.011 319.236 283.763 319.468 283.467 319.628C283.179 319.796 282.827 319.88 282.411 319.88C282.219 319.88 282.051 319.868 281.907 319.844C281.763 319.828 281.639 319.808 281.535 319.784V318.944C281.623 318.96 281.727 318.976 281.847 318.992C281.975 319.008 282.107 319.016 282.243 319.016C282.491 319.016 282.703 318.968 282.879 318.872C283.063 318.784 283.219 318.652 283.347 318.476C283.475 318.308 283.583 318.108 283.671 317.876L284.007 317.024L281.415 310.568ZM296.697 317L295.665 314.348H292.269L291.249 317H290.157L293.505 308.396H294.477L297.813 317H296.697ZM294.381 310.796C294.357 310.732 294.317 310.616 294.261 310.448C294.205 310.28 294.149 310.108 294.093 309.932C294.045 309.748 294.005 309.608 293.973 309.512C293.933 309.672 293.889 309.836 293.841 310.004C293.801 310.164 293.757 310.312 293.709 310.448C293.669 310.584 293.633 310.7 293.601 310.796L292.629 313.388H295.341L294.381 310.796ZM299.657 317H298.601V307.88H299.657V317ZM302.511 310.568V317H301.455V310.568H302.511ZM301.995 308.156C302.155 308.156 302.295 308.212 302.415 308.324C302.543 308.428 302.607 308.596 302.607 308.828C302.607 309.052 302.543 309.22 302.415 309.332C302.295 309.444 302.155 309.5 301.995 309.5C301.819 309.5 301.671 309.444 301.551 309.332C301.431 309.22 301.371 309.052 301.371 308.828C301.371 308.596 301.431 308.428 301.551 308.324C301.671 308.212 301.819 308.156 301.995 308.156ZM306.888 317.12C306.32 317.12 305.812 317.004 305.364 316.772C304.924 316.54 304.576 316.18 304.32 315.692C304.072 315.204 303.948 314.58 303.948 313.82C303.948 313.028 304.08 312.384 304.344 311.888C304.608 311.392 304.964 311.028 305.412 310.796C305.868 310.564 306.384 310.448 306.96 310.448C307.288 310.448 307.604 310.484 307.908 310.556C308.212 310.62 308.46 310.7 308.652 310.796L308.328 311.672C308.136 311.6 307.912 311.532 307.656 311.468C307.4 311.404 307.16 311.372 306.936 311.372C306.504 311.372 306.148 311.464 305.868 311.648C305.588 311.832 305.38 312.104 305.244 312.464C305.108 312.824 305.04 313.272 305.04 313.808C305.04 314.32 305.108 314.756 305.244 315.116C305.38 315.476 305.584 315.748 305.856 315.932C306.128 316.116 306.468 316.208 306.876 316.208C307.228 316.208 307.536 316.172 307.8 316.1C308.072 316.028 308.32 315.94 308.544 315.836V316.772C308.328 316.884 308.088 316.968 307.824 317.024C307.568 317.088 307.256 317.12 306.888 317.12ZM312.318 310.448C312.87 310.448 313.342 310.568 313.734 310.808C314.134 311.048 314.438 311.388 314.646 311.828C314.862 312.26 314.97 312.768 314.97 313.352V313.988H310.566C310.582 314.716 310.766 315.272 311.118 315.656C311.478 316.032 311.978 316.22 312.618 316.22C313.026 316.22 313.386 316.184 313.698 316.112C314.018 316.032 314.346 315.92 314.682 315.776V316.7C314.354 316.844 314.03 316.948 313.71 317.012C313.39 317.084 313.01 317.12 312.57 317.12C311.962 317.12 311.422 316.996 310.95 316.748C310.486 316.5 310.122 316.132 309.858 315.644C309.602 315.148 309.474 314.544 309.474 313.832C309.474 313.128 309.59 312.524 309.822 312.02C310.062 311.516 310.394 311.128 310.818 310.856C311.25 310.584 311.75 310.448 312.318 310.448ZM312.306 311.312C311.802 311.312 311.402 311.476 311.106 311.804C310.818 312.124 310.646 312.572 310.59 313.148H313.866C313.866 312.78 313.81 312.46 313.698 312.188C313.586 311.916 313.414 311.704 313.182 311.552C312.958 311.392 312.666 311.312 312.306 311.312ZM325.653 317H324.381L321.345 312.908L320.469 313.676V317H319.389V308.432H320.469V312.656C320.709 312.384 320.953 312.112 321.201 311.84C321.449 311.568 321.697 311.296 321.945 311.024L324.261 308.432H325.521L322.125 312.164L325.653 317ZM329.53 310.448C330.298 310.448 330.878 310.636 331.27 311.012C331.662 311.38 331.858 311.98 331.858 312.812V317H330.814V312.884C330.814 312.364 330.698 311.976 330.466 311.72C330.234 311.464 329.87 311.336 329.374 311.336C328.662 311.336 328.17 311.536 327.898 311.936C327.626 312.336 327.49 312.912 327.49 313.664V317H326.434V310.568H327.286L327.442 311.444H327.502C327.646 311.22 327.822 311.036 328.03 310.892C328.246 310.74 328.482 310.628 328.738 310.556C328.994 310.484 329.258 310.448 329.53 310.448ZM334.668 310.568V317H333.612V310.568H334.668ZM334.152 308.156C334.312 308.156 334.452 308.212 334.572 308.324C334.7 308.428 334.764 308.596 334.764 308.828C334.764 309.052 334.7 309.22 334.572 309.332C334.452 309.444 334.312 309.5 334.152 309.5C333.976 309.5 333.828 309.444 333.708 309.332C333.588 309.22 333.528 309.052 333.528 308.828C333.528 308.596 333.588 308.428 333.708 308.324C333.828 308.212 333.976 308.156 334.152 308.156ZM338.746 310.448C339.17 310.448 339.55 310.528 339.886 310.688C340.23 310.848 340.522 311.092 340.762 311.42H340.822L340.966 310.568H341.806V317.108C341.806 317.716 341.702 318.224 341.494 318.632C341.286 319.048 340.97 319.36 340.546 319.568C340.122 319.776 339.582 319.88 338.926 319.88C338.462 319.88 338.034 319.844 337.642 319.772C337.258 319.708 336.914 319.608 336.61 319.472V318.5C336.818 318.604 337.046 318.692 337.294 318.764C337.542 318.844 337.81 318.904 338.098 318.944C338.386 318.984 338.682 319.004 338.986 319.004C339.538 319.004 339.97 318.84 340.282 318.512C340.602 318.192 340.762 317.752 340.762 317.192V316.94C340.762 316.844 340.766 316.708 340.774 316.532C340.782 316.348 340.79 316.22 340.798 316.148H340.75C340.526 316.476 340.246 316.72 339.91 316.88C339.582 317.04 339.198 317.12 338.758 317.12C337.926 317.12 337.274 316.828 336.802 316.244C336.338 315.66 336.106 314.844 336.106 313.796C336.106 313.108 336.21 312.516 336.418 312.02C336.634 311.516 336.938 311.128 337.33 310.856C337.722 310.584 338.194 310.448 338.746 310.448ZM338.89 311.336C338.53 311.336 338.222 311.432 337.966 311.624C337.718 311.816 337.526 312.096 337.39 312.464C337.262 312.832 337.198 313.28 337.198 313.808C337.198 314.6 337.342 315.208 337.63 315.632C337.926 316.048 338.354 316.256 338.914 316.256C339.242 316.256 339.522 316.216 339.754 316.136C339.986 316.048 340.178 315.916 340.33 315.74C340.482 315.556 340.594 315.324 340.666 315.044C340.738 314.764 340.774 314.432 340.774 314.048V313.796C340.774 313.212 340.706 312.74 340.57 312.38C340.442 312.02 340.238 311.756 339.958 311.588C339.678 311.42 339.322 311.336 338.89 311.336ZM344.665 310.556C344.665 310.708 344.657 310.864 344.641 311.024C344.633 311.184 344.621 311.328 344.605 311.456H344.677C344.813 311.232 344.985 311.048 345.193 310.904C345.401 310.76 345.633 310.652 345.889 310.58C346.145 310.5 346.409 310.46 346.681 310.46C347.201 310.46 347.633 310.544 347.977 310.712C348.329 310.872 348.593 311.124 348.769 311.468C348.945 311.812 349.033 312.26 349.033 312.812V317H347.989V312.884C347.989 312.364 347.873 311.976 347.641 311.72C347.409 311.464 347.045 311.336 346.549 311.336C346.069 311.336 345.693 311.428 345.421 311.612C345.149 311.788 344.953 312.052 344.833 312.404C344.721 312.748 344.665 313.172 344.665 313.676V317H343.609V307.88H344.665V310.556ZM352.935 316.256C353.095 316.256 353.259 316.244 353.427 316.22C353.595 316.188 353.731 316.156 353.835 316.124V316.928C353.723 316.984 353.563 317.028 353.355 317.06C353.147 317.1 352.947 317.12 352.755 317.12C352.419 317.12 352.107 317.064 351.819 316.952C351.539 316.832 351.311 316.628 351.135 316.34C350.959 316.052 350.871 315.648 350.871 315.128V311.384H349.959V310.88L350.883 310.46L351.303 309.092H351.927V310.568H353.787V311.384H351.927V315.104C351.927 315.496 352.019 315.788 352.203 315.98C352.395 316.164 352.639 316.256 352.935 316.256Z" fill="#F9FAFB" />
                      <path d="M228.952 336.28C228.76 336.28 228.592 336.264 228.448 336.232C228.304 336.208 228.176 336.172 228.064 336.124V335.212C228.192 335.244 228.328 335.272 228.472 335.296C228.616 335.32 228.768 335.332 228.928 335.332C229.128 335.332 229.316 335.292 229.492 335.212C229.676 335.132 229.824 334.992 229.936 334.792C230.048 334.592 230.104 334.312 230.104 333.952V325.432H231.184V333.868C231.184 334.42 231.092 334.872 230.908 335.224C230.724 335.584 230.464 335.848 230.128 336.016C229.792 336.192 229.4 336.28 228.952 336.28ZM238.437 327.568V334H237.573L237.417 333.148H237.369C237.233 333.372 237.057 333.556 236.841 333.7C236.625 333.844 236.389 333.948 236.133 334.012C235.877 334.084 235.609 334.12 235.329 334.12C234.817 334.12 234.385 334.04 234.033 333.88C233.689 333.712 233.429 333.456 233.253 333.112C233.077 332.768 232.989 332.324 232.989 331.78V327.568H234.057V331.708C234.057 332.22 234.173 332.604 234.405 332.86C234.637 333.116 234.997 333.244 235.485 333.244C235.965 333.244 236.341 333.156 236.613 332.98C236.893 332.796 237.089 332.532 237.201 332.188C237.321 331.836 237.381 331.412 237.381 330.916V327.568H238.437ZM243.335 327.448C244.103 327.448 244.683 327.636 245.075 328.012C245.467 328.38 245.663 328.98 245.663 329.812V334H244.619V329.884C244.619 329.364 244.503 328.976 244.271 328.72C244.039 328.464 243.675 328.336 243.179 328.336C242.467 328.336 241.975 328.536 241.703 328.936C241.431 329.336 241.295 329.912 241.295 330.664V334H240.239V327.568H241.091L241.247 328.444H241.307C241.451 328.22 241.627 328.036 241.835 327.892C242.051 327.74 242.287 327.628 242.543 327.556C242.799 327.484 243.063 327.448 243.335 327.448ZM253.534 334H252.502V328.012C252.502 327.78 252.502 327.584 252.502 327.424C252.51 327.264 252.518 327.116 252.526 326.98C252.534 326.836 252.542 326.688 252.55 326.536C252.422 326.664 252.306 326.772 252.202 326.86C252.098 326.948 251.966 327.06 251.806 327.196L250.894 327.94L250.342 327.232L252.658 325.432H253.534V334ZM262.142 334H256.478V333.124L258.722 330.856C259.154 330.424 259.518 330.04 259.814 329.704C260.11 329.368 260.334 329.04 260.486 328.72C260.638 328.392 260.714 328.036 260.714 327.652C260.714 327.18 260.574 326.824 260.294 326.584C260.014 326.336 259.65 326.212 259.202 326.212C258.786 326.212 258.418 326.284 258.098 326.428C257.786 326.572 257.466 326.772 257.138 327.028L256.574 326.32C256.798 326.128 257.042 325.956 257.306 325.804C257.578 325.652 257.87 325.532 258.182 325.444C258.502 325.356 258.842 325.312 259.202 325.312C259.738 325.312 260.198 325.404 260.582 325.588C260.966 325.772 261.262 326.036 261.47 326.38C261.686 326.716 261.794 327.12 261.794 327.592C261.794 327.928 261.742 328.248 261.638 328.552C261.534 328.848 261.386 329.14 261.194 329.428C261.002 329.716 260.77 330.008 260.498 330.304C260.226 330.6 259.926 330.908 259.598 331.228L257.81 332.992V333.04H262.142V334ZM264.833 332.74C264.761 333.02 264.669 333.324 264.557 333.652C264.445 333.98 264.321 334.304 264.185 334.624C264.057 334.952 263.929 335.26 263.801 335.548H263.021C263.101 335.244 263.177 334.916 263.249 334.564C263.329 334.22 263.401 333.88 263.465 333.544C263.529 333.2 263.581 332.888 263.621 332.608H264.749L264.833 332.74ZM274.617 334H268.953V333.124L271.197 330.856C271.629 330.424 271.993 330.04 272.289 329.704C272.585 329.368 272.809 329.04 272.961 328.72C273.113 328.392 273.189 328.036 273.189 327.652C273.189 327.18 273.049 326.824 272.769 326.584C272.489 326.336 272.125 326.212 271.677 326.212C271.261 326.212 270.893 326.284 270.573 326.428C270.261 326.572 269.941 326.772 269.613 327.028L269.049 326.32C269.273 326.128 269.517 325.956 269.781 325.804C270.053 325.652 270.345 325.532 270.657 325.444C270.977 325.356 271.317 325.312 271.677 325.312C272.213 325.312 272.673 325.404 273.057 325.588C273.441 325.772 273.737 326.036 273.945 326.38C274.161 326.716 274.269 327.12 274.269 327.592C274.269 327.928 274.217 328.248 274.113 328.552C274.009 328.848 273.861 329.14 273.669 329.428C273.477 329.716 273.245 330.008 272.973 330.304C272.701 330.6 272.401 330.908 272.073 331.228L270.285 332.992V333.04H274.617V334ZM281.28 329.704C281.28 330.4 281.228 331.02 281.124 331.564C281.02 332.108 280.852 332.572 280.62 332.956C280.396 333.332 280.1 333.62 279.732 333.82C279.372 334.02 278.936 334.12 278.424 334.12C277.784 334.12 277.252 333.944 276.828 333.592C276.412 333.24 276.1 332.736 275.892 332.08C275.692 331.416 275.592 330.624 275.592 329.704C275.592 328.776 275.684 327.984 275.868 327.328C276.06 326.672 276.364 326.172 276.78 325.828C277.196 325.476 277.744 325.3 278.424 325.3C279.064 325.3 279.596 325.476 280.02 325.828C280.444 326.172 280.76 326.672 280.968 327.328C281.176 327.984 281.28 328.776 281.28 329.704ZM276.648 329.704C276.648 330.488 276.704 331.14 276.816 331.66C276.936 332.18 277.124 332.572 277.38 332.836C277.644 333.092 277.992 333.22 278.424 333.22C278.856 333.22 279.2 333.092 279.456 332.836C279.72 332.58 279.912 332.192 280.032 331.672C280.152 331.144 280.212 330.488 280.212 329.704C280.212 328.92 280.152 328.272 280.032 327.76C279.912 327.24 279.72 326.852 279.456 326.596C279.2 326.332 278.856 326.2 278.424 326.2C277.992 326.2 277.644 326.332 277.38 326.596C277.124 326.852 276.936 327.24 276.816 327.76C276.704 328.272 276.648 328.92 276.648 329.704ZM287.871 334H282.207V333.124L284.451 330.856C284.883 330.424 285.247 330.04 285.543 329.704C285.839 329.368 286.063 329.04 286.215 328.72C286.367 328.392 286.443 328.036 286.443 327.652C286.443 327.18 286.303 326.824 286.023 326.584C285.743 326.336 285.379 326.212 284.931 326.212C284.515 326.212 284.147 326.284 283.827 326.428C283.515 326.572 283.195 326.772 282.867 327.028L282.303 326.32C282.527 326.128 282.771 325.956 283.035 325.804C283.307 325.652 283.599 325.532 283.911 325.444C284.231 325.356 284.571 325.312 284.931 325.312C285.467 325.312 285.927 325.404 286.311 325.588C286.695 325.772 286.991 326.036 287.199 326.38C287.415 326.716 287.523 327.12 287.523 327.592C287.523 327.928 287.471 328.248 287.367 328.552C287.263 328.848 287.115 329.14 286.923 329.428C286.731 329.716 286.499 330.008 286.227 330.304C285.955 330.6 285.655 330.908 285.327 331.228L283.539 332.992V333.04H287.871V334ZM294.174 327.436C294.174 327.82 294.102 328.152 293.958 328.432C293.814 328.712 293.606 328.94 293.334 329.116C293.07 329.292 292.758 329.416 292.398 329.488V329.536C293.086 329.616 293.598 329.832 293.934 330.184C294.27 330.536 294.438 330.996 294.438 331.564C294.438 332.06 294.322 332.504 294.09 332.896C293.858 333.28 293.498 333.58 293.01 333.796C292.53 334.012 291.91 334.12 291.15 334.12C290.702 334.12 290.286 334.084 289.902 334.012C289.518 333.948 289.15 333.828 288.798 333.652V332.668C289.158 332.844 289.546 332.984 289.962 333.088C290.378 333.184 290.778 333.232 291.162 333.232C291.93 333.232 292.482 333.084 292.818 332.788C293.162 332.484 293.334 332.068 293.334 331.54C293.334 331.18 293.238 330.892 293.046 330.676C292.862 330.452 292.59 330.288 292.23 330.184C291.87 330.08 291.438 330.028 290.934 330.028H290.106V329.128H290.946C291.418 329.128 291.81 329.06 292.122 328.924C292.442 328.788 292.682 328.6 292.842 328.36C293.01 328.112 293.094 327.828 293.094 327.508C293.094 327.092 292.954 326.772 292.674 326.548C292.394 326.316 292.014 326.2 291.534 326.2C291.23 326.2 290.954 326.232 290.706 326.296C290.458 326.352 290.226 326.436 290.01 326.548C289.802 326.652 289.59 326.776 289.374 326.92L288.846 326.2C289.054 326.04 289.29 325.892 289.554 325.756C289.826 325.62 290.126 325.512 290.454 325.432C290.782 325.352 291.138 325.312 291.522 325.312C292.418 325.312 293.082 325.512 293.514 325.912C293.954 326.312 294.174 326.82 294.174 327.436ZM300.631 324.88H301.507V336.892H300.631V324.88ZM311.269 334H310.237V328.012C310.237 327.78 310.237 327.584 310.237 327.424C310.245 327.264 310.253 327.116 310.261 326.98C310.269 326.836 310.277 326.688 310.285 326.536C310.157 326.664 310.041 326.772 309.937 326.86C309.833 326.948 309.701 327.06 309.541 327.196L308.629 327.94L308.077 327.232L310.393 325.432H311.269V334ZM319.877 334H314.213V333.124L316.457 330.856C316.889 330.424 317.253 330.04 317.549 329.704C317.845 329.368 318.069 329.04 318.221 328.72C318.373 328.392 318.449 328.036 318.449 327.652C318.449 327.18 318.309 326.824 318.029 326.584C317.749 326.336 317.385 326.212 316.937 326.212C316.521 326.212 316.153 326.284 315.833 326.428C315.521 326.572 315.201 326.772 314.873 327.028L314.309 326.32C314.533 326.128 314.777 325.956 315.041 325.804C315.313 325.652 315.605 325.532 315.917 325.444C316.237 325.356 316.577 325.312 316.937 325.312C317.473 325.312 317.933 325.404 318.317 325.588C318.701 325.772 318.997 326.036 319.205 326.38C319.421 326.716 319.529 327.12 319.529 327.592C319.529 327.928 319.477 328.248 319.373 328.552C319.269 328.848 319.121 329.14 318.929 329.428C318.737 329.716 318.505 330.008 318.233 330.304C317.961 330.6 317.661 330.908 317.333 331.228L315.545 332.992V333.04H319.877V334ZM321.128 333.352C321.128 333.056 321.2 332.848 321.344 332.728C321.488 332.608 321.66 332.548 321.86 332.548C322.068 332.548 322.244 332.608 322.388 332.728C322.54 332.848 322.616 333.056 322.616 333.352C322.616 333.64 322.54 333.848 322.388 333.976C322.244 334.104 322.068 334.168 321.86 334.168C321.66 334.168 321.488 334.104 321.344 333.976C321.2 333.848 321.128 333.64 321.128 333.352ZM321.128 328.216C321.128 327.912 321.2 327.7 321.344 327.58C321.488 327.46 321.66 327.4 321.86 327.4C322.068 327.4 322.244 327.46 322.388 327.58C322.54 327.7 322.616 327.912 322.616 328.216C322.616 328.504 322.54 328.712 322.388 328.84C322.244 328.968 322.068 329.032 321.86 329.032C321.66 329.032 321.488 328.968 321.344 328.84C321.2 328.712 321.128 328.504 321.128 328.216ZM329.859 332.056H328.611V334H327.591V332.056H323.487V331.156L327.519 325.384H328.611V331.108H329.859V332.056ZM327.591 328.408C327.591 328.2 327.591 328.012 327.591 327.844C327.599 327.668 327.607 327.504 327.615 327.352C327.623 327.2 327.627 327.056 327.627 326.92C327.635 326.776 327.643 326.64 327.651 326.512H327.603C327.539 326.664 327.459 326.828 327.363 327.004C327.267 327.18 327.175 327.328 327.087 327.448L324.519 331.108H327.591V328.408ZM333.162 328.744C333.746 328.744 334.254 328.844 334.686 329.044C335.118 329.244 335.45 329.532 335.682 329.908C335.922 330.276 336.042 330.728 336.042 331.264C336.042 331.856 335.914 332.368 335.658 332.8C335.402 333.224 335.034 333.552 334.554 333.784C334.082 334.008 333.51 334.12 332.838 334.12C332.398 334.12 331.982 334.08 331.59 334C331.206 333.92 330.882 333.804 330.618 333.652V332.656C330.906 332.832 331.254 332.972 331.662 333.076C332.078 333.172 332.474 333.22 332.85 333.22C333.274 333.22 333.642 333.156 333.954 333.028C334.274 332.892 334.522 332.688 334.698 332.416C334.874 332.136 334.962 331.788 334.962 331.372C334.962 330.812 334.79 330.384 334.446 330.088C334.102 329.784 333.558 329.632 332.814 329.632C332.59 329.632 332.334 329.652 332.046 329.692C331.758 329.732 331.526 329.772 331.35 329.812L330.822 329.476L331.146 325.432H335.442V326.392H332.046L331.842 328.876C331.978 328.852 332.162 328.824 332.394 328.792C332.626 328.76 332.882 328.744 333.162 328.744ZM342.798 325.432C343.918 325.432 344.734 325.652 345.246 326.092C345.758 326.532 346.014 327.152 346.014 327.952C346.014 328.304 345.954 328.644 345.834 328.972C345.722 329.292 345.534 329.58 345.27 329.836C345.006 330.092 344.654 330.296 344.214 330.448C343.774 330.592 343.234 330.664 342.594 330.664H341.61V334H340.53V325.432H342.798ZM342.702 326.356H341.61V329.74H342.474C343.018 329.74 343.47 329.684 343.83 329.572C344.19 329.452 344.458 329.264 344.634 329.008C344.81 328.752 344.898 328.416 344.898 328C344.898 327.448 344.722 327.036 344.37 326.764C344.018 326.492 343.462 326.356 342.702 326.356ZM351.336 334L348.516 326.488H348.468C348.484 326.648 348.496 326.852 348.504 327.1C348.52 327.348 348.532 327.62 348.54 327.916C348.548 328.204 348.552 328.5 348.552 328.804V334H347.556V325.432H349.152L351.792 332.452H351.84L354.528 325.432H356.112V334H355.044V328.732C355.044 328.452 355.048 328.176 355.056 327.904C355.064 327.624 355.076 327.364 355.092 327.124C355.108 326.876 355.12 326.668 355.128 326.5H355.08L352.224 334H351.336Z" fill="#F9FAFB" />
                      <line x1="206.5" y1="242" x2="206.5" y2="235" stroke="#7D8EAB" stroke-dasharray="2 2" />
                      <line x1="206.5" y1="264" x2="206.5" y2="257" stroke="#7D8EAB" stroke-dasharray="2 2" />
                      <line x1="97" y1="180.5" x2="175" y2="180.5" stroke="#C4CDD9" />
                      <path d="M179.5 179.634C180.167 180.019 180.167 180.981 179.5 181.366L175.75 183.531C175.083 183.916 174.25 183.435 174.25 182.665V178.335C174.25 177.565 175.083 177.084 175.75 177.469L179.5 179.634Z" fill="#C4CDD9" />
                      <path d="M313.5 179.634C314.167 180.019 314.167 180.981 313.5 181.366L309.75 183.531C309.083 183.916 308.25 183.435 308.25 182.665V178.335C308.25 177.565 309.083 177.084 309.75 177.469L313.5 179.634Z" fill="#C4CDD9" />
                      <line x1="234" y1="180.5" x2="310" y2="180.5" stroke="#C4CDD9" />
                      <path d="M217.52 192.538C217.52 191.132 217.52 190.428 217.8 189.891C218.047 189.418 218.441 189.034 218.926 188.793C219.477 188.52 220.198 188.52 221.641 188.52H228.853C230.296 188.52 231.32 188.52 231.871 188.793C232.356 189.034 232.75 189.418 232.997 189.891C233.277 190.428 233.277 191.132 233.277 192.538V197.059C233.277 198.466 233.277 199.17 232.997 199.707C232.75 200.179 232.356 200.564 231.871 200.804C231.32 201.078 230.296 201.078 228.853 201.078H226.693C226.157 201.078 225.889 201.078 225.633 201.13C225.406 201.175 225.186 201.25 224.979 201.353C224.746 201.469 224.537 201.632 224.118 201.959L222.07 203.557C221.713 203.835 221.534 203.975 221.384 203.975C221.253 203.975 221.129 203.917 221.048 203.817C220.954 203.703 220.954 203.48 220.954 203.034V201.078C220.156 201.078 219.756 201.078 219.429 200.993C218.54 200.76 217.846 200.083 217.607 199.217C217.52 198.897 217.52 198.508 217.52 197.729V192.538Z" fill="white" />
                      <path d="M220.954 193.124H225.247M220.954 196.055H228.559M220.954 201.078V203.034C220.954 203.48 220.954 203.703 221.048 203.817C221.129 203.917 221.253 203.975 221.384 203.975C221.534 203.975 221.713 203.835 222.07 203.557L224.118 201.959C224.537 201.632 224.746 201.469 224.979 201.353C225.186 201.25 225.406 201.175 225.633 201.13C225.889 201.078 226.157 201.078 226.693 201.078H228.853C230.296 201.078 231.32 201.078 231.871 200.804C232.356 200.564 232.75 200.179 232.997 199.707C233.277 199.17 233.277 198.466 233.277 197.059V192.538C233.277 191.132 233.277 190.428 232.997 189.891C232.75 189.418 232.356 189.034 231.871 188.793C231.32 188.52 230.296 188.52 228.853 188.52H221.641C220.198 188.52 219.477 188.52 218.926 188.793C218.441 189.034 218.047 189.418 217.8 189.891C217.52 190.428 217.52 191.132 217.52 192.538V197.729C217.52 198.508 217.52 198.897 217.607 199.217C217.846 200.083 218.54 200.76 219.429 200.993C219.756 201.078 220.156 201.078 220.954 201.078Z" stroke="#4C5B76" stroke-width="1.43512" stroke-linecap="round" stroke-linejoin="round" />
                      <path d="M350.52 192.538C350.52 191.132 350.52 190.428 350.8 189.891C351.047 189.418 351.441 189.034 351.926 188.793C352.477 188.52 353.198 188.52 354.641 188.52H361.853C363.296 188.52 364.32 188.52 364.871 188.793C365.356 189.034 365.75 189.418 365.997 189.891C366.277 190.428 366.277 191.132 366.277 192.538V197.059C366.277 198.466 366.277 199.17 365.997 199.707C365.75 200.179 365.356 200.564 364.871 200.804C364.32 201.078 363.296 201.078 361.853 201.078H359.693C359.157 201.078 358.889 201.078 358.633 201.13C358.406 201.175 358.186 201.25 357.979 201.353C357.746 201.469 357.537 201.632 357.118 201.959L355.07 203.557C354.713 203.835 354.534 203.975 354.384 203.975C354.253 203.975 354.129 203.917 354.048 203.817C353.954 203.703 353.954 203.48 353.954 203.034V201.078C353.156 201.078 352.756 201.078 352.429 200.993C351.54 200.76 350.846 200.083 350.607 199.217C350.52 198.897 350.52 198.508 350.52 197.729V192.538Z" fill="white" />
                      <path d="M353.954 193.124H358.247M353.954 196.055H361.559M353.954 201.078V203.034C353.954 203.48 353.954 203.703 354.048 203.817C354.129 203.917 354.253 203.975 354.384 203.975C354.534 203.975 354.713 203.835 355.07 203.557L357.118 201.959C357.537 201.632 357.746 201.469 357.979 201.353C358.186 201.25 358.406 201.175 358.633 201.13C358.889 201.078 359.157 201.078 359.693 201.078H361.853C363.296 201.078 364.32 201.078 364.871 200.804C365.356 200.564 365.75 200.179 365.997 199.707C366.277 199.17 366.277 198.466 366.277 197.059V192.538C366.277 191.132 366.277 190.428 365.997 189.891C365.75 189.418 365.356 189.034 364.871 188.793C364.32 188.52 363.296 188.52 361.853 188.52H354.641C353.198 188.52 352.477 188.52 351.926 188.793C351.441 189.034 351.047 189.418 350.8 189.891C350.52 190.428 350.52 191.132 350.52 192.538V197.729C350.52 198.508 350.52 198.897 350.607 199.217C350.846 200.083 351.54 200.76 352.429 200.993C352.756 201.078 353.156 201.078 353.954 201.078Z" stroke="#303A4C" stroke-width="1.43512" stroke-linecap="round" stroke-linejoin="round" />
                      <circle cx="325" cy="160" r="8" fill="#48C695" />
                      <path d="M325.371 163.329C323.976 163.329 323.211 162.636 323.211 161.285V159.152C323.211 157.783 323.976 157.072 325.407 157.072C326.731 157.072 327.407 157.676 327.451 158.769H326.42C326.376 158.289 326.047 157.996 325.398 157.996C324.642 157.996 324.278 158.396 324.278 159.196V159.907C324.633 159.525 325.096 159.347 325.7 159.347C326.856 159.347 327.513 160.023 327.513 161.285C327.513 162.618 326.793 163.329 325.371 163.329ZM325.38 162.405C326.1 162.405 326.438 162.014 326.438 161.312C326.438 160.636 326.118 160.272 325.46 160.272C324.9 160.272 324.509 160.538 324.278 161.072V161.24C324.278 162.014 324.651 162.405 325.38 162.405Z" fill="white" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M335.079 174.801C335.079 174.446 335.367 174.159 335.721 174.159H347.239C347.593 174.159 347.88 174.446 347.88 174.801C347.88 175.155 347.593 175.442 347.239 175.442H335.721C335.367 175.442 335.079 175.155 335.079 174.801Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M336.564 172.641C336.564 172.287 336.852 172 337.206 172H345.327C345.681 172 345.968 172.287 345.968 172.641C345.968 172.995 345.681 173.282 345.327 173.282H337.206C336.852 173.282 336.564 172.995 336.564 172.641Z" fill="#303A4C" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M334 178.67C334 177.372 335.053 176.319 336.351 176.319H346.61C347.908 176.319 348.96 177.372 348.96 178.67V183.889C348.96 185.188 347.908 186.24 346.61 186.24H336.351C335.053 186.24 334 185.188 334 183.889V178.67ZM339.106 180.314C339.106 179.405 339.843 178.668 340.752 178.668H340.945V178.326C340.945 178.019 341.194 177.77 341.5 177.77C341.807 177.77 342.056 178.019 342.056 178.326V178.668H342.654C342.961 178.668 343.21 178.917 343.21 179.224C343.21 179.53 342.961 179.779 342.654 179.779H342.056V180.848H342.419C343.328 180.848 344.065 181.585 344.065 182.494C344.065 183.402 343.328 184.139 342.419 184.139H342.056V184.481C342.056 184.788 341.807 185.037 341.5 185.037C341.194 185.037 340.945 184.788 340.945 184.481V184.139H340.089C339.783 184.139 339.534 183.89 339.534 183.583C339.534 183.277 339.783 183.028 340.089 183.028H340.945V181.959H340.752C339.843 181.959 339.106 181.222 339.106 180.314ZM340.945 180.848V179.779H340.752C340.457 179.779 340.218 180.018 340.218 180.314C340.218 180.609 340.457 180.848 340.752 180.848H340.945ZM342.056 181.959V183.028H342.419C342.714 183.028 342.953 182.789 342.953 182.494C342.953 182.198 342.714 181.959 342.419 181.959H342.056Z" fill="#303A4C" />
                      <rect x="113.565" y="171.565" width="46.8708" height="17.8708" rx="4.43542" fill="#F9FAFB" />
                      <rect x="113.565" y="171.565" width="46.8708" height="17.8708" rx="4.43542" stroke="#C4CDD9" stroke-width="1.12915" />
                      <circle cx="125.5" cy="180.5" r="6.5" fill="#517DFF" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M128.31 179.115C128.227 178.229 127.463 177.93 126.498 177.842L126.502 176.614L125.754 176.611L125.75 177.808C125.554 177.807 125.353 177.81 125.153 177.814L125.157 176.609L124.41 176.607L124.406 177.835C124.244 177.838 124.085 177.841 123.93 177.84L123.929 177.837L122.898 177.833L122.896 178.632C122.896 178.632 123.448 178.623 123.439 178.633C123.742 178.634 123.84 178.81 123.868 178.962L123.864 180.362C123.885 180.362 123.912 180.363 123.943 180.367L123.864 180.367L123.857 182.328C123.844 182.423 123.787 182.575 123.576 182.575C123.585 182.584 123.032 182.573 123.032 182.573L122.881 183.466L123.854 183.469C123.964 183.47 124.073 183.471 124.181 183.473C124.25 183.474 124.32 183.475 124.388 183.475L124.385 184.718L125.132 184.72L125.136 183.491C125.341 183.496 125.539 183.498 125.733 183.498L125.729 184.722L126.477 184.725L126.481 183.484C127.739 183.416 128.62 183.102 128.732 181.922C128.824 180.971 128.378 180.545 127.665 180.372C128.099 180.152 128.371 179.764 128.31 179.115ZM127.255 181.769C127.253 182.621 125.913 182.598 125.301 182.588C125.246 182.587 125.197 182.586 125.156 182.586L125.161 180.94C125.212 180.94 125.274 180.938 125.344 180.937C125.971 180.924 127.257 180.898 127.255 181.769ZM125.286 180.188C125.798 180.198 126.912 180.22 126.914 179.445C126.917 178.653 125.845 178.678 125.321 178.691C125.262 178.692 125.211 178.693 125.168 178.693L125.163 180.186C125.198 180.186 125.24 180.187 125.286 180.188Z" fill="white" />
                      <path d="M140.2 184H135.48V183.27L137.35 181.38C137.71 181.02 138.013 180.7 138.26 180.42C138.507 180.14 138.693 179.867 138.82 179.6C138.947 179.327 139.01 179.03 139.01 178.71C139.01 178.317 138.893 178.02 138.66 177.82C138.427 177.613 138.123 177.51 137.75 177.51C137.403 177.51 137.097 177.57 136.83 177.69C136.57 177.81 136.303 177.977 136.03 178.19L135.56 177.6C135.747 177.44 135.95 177.297 136.17 177.17C136.397 177.043 136.64 176.943 136.9 176.87C137.167 176.797 137.45 176.76 137.75 176.76C138.197 176.76 138.58 176.837 138.9 176.99C139.22 177.143 139.467 177.363 139.64 177.65C139.82 177.93 139.91 178.267 139.91 178.66C139.91 178.94 139.867 179.207 139.78 179.46C139.693 179.707 139.57 179.95 139.41 180.19C139.25 180.43 139.057 180.673 138.83 180.92C138.603 181.167 138.353 181.423 138.08 181.69L136.59 183.16V183.2H140.2V184ZM142.643 182.95C142.583 183.183 142.506 183.437 142.413 183.71C142.319 183.983 142.216 184.253 142.103 184.52C141.996 184.793 141.889 185.05 141.783 185.29H141.133C141.199 185.037 141.263 184.763 141.323 184.47C141.389 184.183 141.449 183.9 141.503 183.62C141.556 183.333 141.599 183.073 141.633 182.84H142.573L142.643 182.95ZM146.148 179.62C146.635 179.62 147.058 179.703 147.418 179.87C147.778 180.037 148.055 180.277 148.248 180.59C148.448 180.897 148.548 181.273 148.548 181.72C148.548 182.213 148.442 182.64 148.228 183C148.015 183.353 147.708 183.627 147.308 183.82C146.915 184.007 146.438 184.1 145.878 184.1C145.512 184.1 145.165 184.067 144.838 184C144.518 183.933 144.248 183.837 144.028 183.71V182.88C144.268 183.027 144.558 183.143 144.898 183.23C145.245 183.31 145.575 183.35 145.888 183.35C146.242 183.35 146.548 183.297 146.808 183.19C147.075 183.077 147.282 182.907 147.428 182.68C147.575 182.447 147.648 182.157 147.648 181.81C147.648 181.343 147.505 180.987 147.218 180.74C146.932 180.487 146.478 180.36 145.858 180.36C145.672 180.36 145.458 180.377 145.218 180.41C144.978 180.443 144.785 180.477 144.638 180.51L144.198 180.23L144.468 176.86H148.048V177.66H145.218L145.048 179.73C145.162 179.71 145.315 179.687 145.508 179.66C145.702 179.633 145.915 179.62 146.148 179.62ZM154.641 182.38H153.601V184H152.751V182.38H149.331V181.63L152.691 176.82H153.601V181.59H154.641V182.38ZM152.751 179.34C152.751 179.167 152.751 179.01 152.751 178.87C152.758 178.723 152.764 178.587 152.771 178.46C152.778 178.333 152.781 178.213 152.781 178.1C152.788 177.98 152.794 177.867 152.801 177.76H152.761C152.708 177.887 152.641 178.023 152.561 178.17C152.481 178.317 152.404 178.44 152.331 178.54L150.191 181.59H152.751V179.34Z" fill="#19191A" />
                      <rect x="247.565" y="171.565" width="46.8708" height="17.8708" rx="4.43542" fill="#F9FAFB" />
                      <rect x="247.565" y="171.565" width="46.8708" height="17.8708" rx="4.43542" stroke="#C4CDD9" stroke-width="1.12915" />
                      <circle cx="259.5" cy="180.5" r="6.5" fill="#517DFF" />
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M262.31 179.115C262.227 178.229 261.463 177.93 260.498 177.842L260.502 176.614L259.754 176.611L259.75 177.808C259.554 177.807 259.353 177.81 259.153 177.814L259.157 176.609L258.41 176.607L258.406 177.835C258.244 177.838 258.085 177.841 257.93 177.84L257.929 177.837L256.898 177.833L256.896 178.632C256.896 178.632 257.448 178.623 257.439 178.633C257.742 178.634 257.84 178.81 257.868 178.962L257.864 180.362C257.885 180.362 257.912 180.363 257.943 180.367L257.864 180.367L257.857 182.328C257.844 182.423 257.787 182.575 257.576 182.575C257.585 182.584 257.032 182.573 257.032 182.573L256.881 183.466L257.854 183.469C257.964 183.47 258.073 183.471 258.181 183.473C258.25 183.474 258.32 183.475 258.388 183.475L258.385 184.718L259.132 184.72L259.136 183.491C259.341 183.496 259.539 183.498 259.733 183.498L259.729 184.722L260.477 184.725L260.481 183.484C261.739 183.416 262.62 183.102 262.732 181.922C262.824 180.971 262.378 180.545 261.665 180.372C262.099 180.152 262.371 179.764 262.31 179.115ZM261.255 181.769C261.253 182.621 259.913 182.598 259.301 182.588C259.246 182.587 259.197 182.586 259.156 182.586L259.161 180.94C259.212 180.94 259.274 180.938 259.344 180.937C259.971 180.924 261.257 180.898 261.255 181.769ZM259.286 180.188C259.798 180.198 260.912 180.22 260.914 179.445C260.917 178.653 259.845 178.678 259.321 178.691C259.262 178.692 259.211 178.693 259.168 178.693L259.163 180.186C259.198 180.186 259.24 180.187 259.286 180.188Z" fill="white" />
                      <path d="M272.55 184H271.69V179.01C271.69 178.817 271.69 178.653 271.69 178.52C271.697 178.387 271.703 178.263 271.71 178.15C271.717 178.03 271.723 177.907 271.73 177.78C271.623 177.887 271.527 177.977 271.44 178.05C271.353 178.123 271.243 178.217 271.11 178.33L270.35 178.95L269.89 178.36L271.82 176.86H272.55V184ZM276.643 182.95C276.583 183.183 276.506 183.437 276.413 183.71C276.319 183.983 276.216 184.253 276.103 184.52C275.996 184.793 275.889 185.05 275.783 185.29H275.133C275.199 185.037 275.263 184.763 275.323 184.47C275.389 184.183 275.449 183.9 275.503 183.62C275.556 183.333 275.599 183.073 275.633 182.84H276.573L276.643 182.95ZM280.948 184H280.088V179.01C280.088 178.817 280.088 178.653 280.088 178.52C280.095 178.387 280.102 178.263 280.108 178.15C280.115 178.03 280.122 177.907 280.128 177.78C280.022 177.887 279.925 177.977 279.838 178.05C279.752 178.123 279.642 178.217 279.508 178.33L278.748 178.95L278.288 178.36L280.218 176.86H280.948V184ZM288.641 182.38H287.601V184H286.751V182.38H283.331V181.63L286.691 176.82H287.601V181.59H288.641V182.38ZM286.751 179.34C286.751 179.167 286.751 179.01 286.751 178.87C286.758 178.723 286.764 178.587 286.771 178.46C286.778 178.333 286.781 178.213 286.781 178.1C286.788 177.98 286.794 177.867 286.801 177.76H286.761C286.708 177.887 286.641 178.023 286.561 178.17C286.481 178.317 286.404 178.44 286.331 178.54L284.191 181.59H286.751V179.34Z" fill="#19191A" />
                      <circle cx="206.461" cy="249.461" r="5.96058" fill="#F9FAFB" stroke="#7D8EAB" />
                      <path d="M203.887 251.265L204.584 251.962L206.448 250.098L208.289 251.939L208.939 251.289L207.098 249.448L208.963 247.583L208.266 246.886L206.401 248.751L204.56 246.91L203.91 247.56L205.751 249.401L203.887 251.265Z" fill="#7D8EAB" />
                      <g filter="url(#filter2_d_389_46700)">
                        <rect x="3" y="63" width="344.222" height="47.6718" rx="12" fill="white" shape-rendering="crispEdges" />
                        <rect x="3.5" y="63.5" width="343.222" height="46.6718" rx="11.5" stroke="#ECEFF3" shape-rendering="crispEdges" />
                        <circle cx="26.8361" cy="80.8771" r="2.80072" stroke="#666666" stroke-width="1.54933" />
                        <circle cx="20.8771" cy="92.7951" r="2.80072" stroke="#666666" stroke-width="1.54933" />
                        <circle cx="32.7951" cy="92.7951" r="2.80072" stroke="#666666" stroke-width="1.54933" />
                        <path d="M27.0144 83.2607L27.0149 87.432" stroke="#666666" stroke-width="1.54933" />
                        <path d="M32.795 90.4114V88.6238C32.795 87.6364 31.9947 86.8361 31.0073 86.8361H22.6648C21.6775 86.8361 20.8771 87.6364 20.8771 88.6238V90.4114" stroke="#666666" stroke-width="1.54933" />
                        <path d="M59.9651 81.4227L55.8438 93.3359H53.558L49.4367 81.4227H51.6225L54.0251 88.7142C54.103 88.9144 54.1809 89.1758 54.2587 89.4984C54.3477 89.8098 54.4312 90.1324 54.509 90.4661C54.598 90.7887 54.6647 91.0779 54.7092 91.3337C54.7426 91.0779 54.7982 90.7887 54.8761 90.4661C54.9651 90.1324 55.0541 89.8098 55.1431 89.4984C55.232 89.1758 55.3099 88.9144 55.3766 88.7142L57.7793 81.4227H59.9651ZM64.6257 84.1257C65.4377 84.1257 66.1329 84.2926 66.7113 84.6263C67.3009 84.9489 67.7569 85.4161 68.0795 86.0278C68.4021 86.6285 68.5634 87.3627 68.5634 88.2303V89.2981H62.5901C62.6123 90.1213 62.8404 90.7609 63.2742 91.2169C63.708 91.6619 64.3087 91.8843 65.0762 91.8843C65.6657 91.8843 66.1885 91.8287 66.6446 91.7175C67.1118 91.5951 67.5901 91.4227 68.0795 91.2002V92.8854C67.6346 93.0968 67.1729 93.2525 66.6946 93.3526C66.2163 93.4527 65.6435 93.5028 64.9761 93.5028C64.0973 93.5028 63.3131 93.3359 62.6235 93.0022C61.9449 92.6574 61.411 92.1402 61.0217 91.4505C60.6435 90.7609 60.4544 89.9044 60.4544 88.881C60.4544 87.8465 60.6268 86.9789 60.9716 86.2781C61.3276 85.5662 61.817 85.0323 62.4399 84.6764C63.0628 84.3093 63.7914 84.1257 64.6257 84.1257ZM64.6257 85.6775C64.0695 85.6775 63.6135 85.861 63.2575 86.2281C62.9127 86.584 62.7069 87.1179 62.6402 87.8298H66.5278C66.5278 87.4072 66.4555 87.0345 66.3109 86.7119C66.1774 86.3894 65.9716 86.1391 65.6935 85.9611C65.4154 85.772 65.0595 85.6775 64.6257 85.6775ZM75.4219 84.1257C75.5554 84.1257 75.7111 84.1313 75.8891 84.1424C76.067 84.1536 76.2172 84.1758 76.3396 84.2092L76.156 86.1613C76.0559 86.1391 75.9224 86.1224 75.7556 86.1113C75.5999 86.089 75.4608 86.0779 75.3385 86.0779C75.0047 86.0779 74.6822 86.1335 74.3707 86.2448C74.0704 86.3449 73.7979 86.5006 73.5531 86.7119C73.3196 86.9122 73.1305 87.1736 72.9858 87.4961C72.8524 87.8187 72.7856 88.2025 72.7856 88.6474V93.3359H70.6833V84.2926H72.3018L72.6021 85.861H72.7022C72.8802 85.5384 73.1026 85.2492 73.3696 84.9934C73.6366 84.7264 73.9425 84.5151 74.2873 84.3593C74.6432 84.2036 75.0214 84.1257 75.4219 84.1257ZM86.0039 93.5028C85.1474 93.5028 84.4021 93.3415 83.7681 93.0189C83.1452 92.6852 82.6613 92.1791 82.3165 91.5006C81.9828 90.8109 81.8159 89.9322 81.8159 88.8643C81.8159 87.752 81.9995 86.851 82.3665 86.1613C82.7447 85.4606 83.262 84.9489 83.9183 84.6263C84.5745 84.2926 85.3254 84.1257 86.1708 84.1257C86.7381 84.1257 87.2442 84.1814 87.6891 84.2926C88.134 84.4038 88.5122 84.5373 88.8237 84.693L88.2063 86.3449C87.8615 86.2114 87.5167 86.1001 87.1719 86.0112C86.827 85.9111 86.4933 85.861 86.1708 85.861C85.6702 85.861 85.2531 85.9722 84.9194 86.1947C84.5968 86.4172 84.3576 86.7509 84.2019 87.1958C84.0462 87.6296 83.9683 88.1802 83.9683 88.8476C83.9683 89.4928 84.0462 90.0323 84.2019 90.4661C84.3688 90.8999 84.6135 91.228 84.9361 91.4505C85.2586 91.6619 85.6591 91.7675 86.1374 91.7675C86.6491 91.7675 87.0996 91.7064 87.4889 91.584C87.8782 91.4616 88.2453 91.2948 88.5901 91.0834V92.9021C88.2453 93.1135 87.8726 93.2636 87.4722 93.3526C87.0829 93.4527 86.5934 93.5028 86.0039 93.5028ZM92.8111 93.3359H90.7087V80.6552H92.8111V93.3359ZM103.525 84.2926V93.3359H101.873L101.589 92.168H101.489C101.3 92.4794 101.055 92.7353 100.755 92.9355C100.455 93.1246 100.127 93.2636 99.7706 93.3526C99.4146 93.4527 99.0476 93.5028 98.6694 93.5028C98.002 93.5028 97.4235 93.386 96.9341 93.1524C96.4447 92.9188 96.072 92.5629 95.8162 92.0846C95.5604 91.5951 95.4324 90.9666 95.4324 90.1991V84.2926H97.5348V89.782C97.5348 90.4494 97.6683 90.9555 97.9352 91.3004C98.2022 91.6341 98.6249 91.8009 99.2033 91.8009C99.7706 91.8009 100.216 91.6841 100.538 91.4505C100.861 91.2058 101.089 90.8554 101.222 90.3994C101.356 89.9433 101.422 89.3816 101.422 88.7142V84.2926H103.525ZM112.361 90.7164C112.361 91.317 112.217 91.8287 111.927 92.2514C111.638 92.663 111.21 92.9744 110.643 93.1858C110.086 93.3971 109.402 93.5028 108.59 93.5028C107.956 93.5028 107.411 93.4583 106.955 93.3693C106.499 93.2803 106.065 93.1413 105.654 92.9522V91.1669C106.099 91.3782 106.594 91.5562 107.139 91.7008C107.684 91.8454 108.19 91.9177 108.657 91.9177C109.236 91.9177 109.653 91.8287 109.908 91.6507C110.164 91.4728 110.292 91.2336 110.292 90.9333C110.292 90.7553 110.242 90.594 110.142 90.4494C110.042 90.3048 109.847 90.1546 109.558 89.9989C109.269 89.8321 108.83 89.6263 108.24 89.3816C107.662 89.148 107.178 88.9144 106.788 88.6808C106.41 88.4472 106.121 88.1691 105.921 87.8465C105.732 87.5128 105.637 87.0957 105.637 86.5951C105.637 85.7831 105.96 85.1713 106.605 84.7598C107.25 84.3371 108.101 84.1257 109.158 84.1257C109.714 84.1257 110.237 84.1814 110.726 84.2926C111.227 84.3927 111.727 84.5596 112.228 84.7931L111.56 86.3449C111.282 86.2225 111.004 86.1168 110.726 86.0278C110.459 85.9277 110.187 85.8499 109.908 85.7943C109.642 85.7386 109.369 85.7108 109.091 85.7108C108.635 85.7108 108.29 85.7831 108.056 85.9277C107.823 86.0612 107.706 86.2503 107.706 86.495C107.706 86.6841 107.762 86.851 107.873 86.9956C107.995 87.1291 108.201 87.2681 108.49 87.4127C108.791 87.5462 109.213 87.7242 109.758 87.9466C110.303 88.158 110.765 88.3805 111.143 88.614C111.533 88.8365 111.833 89.1146 112.044 89.4483C112.256 89.782 112.361 90.2047 112.361 90.7164ZM117.888 91.8176C118.155 91.8176 118.411 91.7953 118.655 91.7508C118.9 91.6952 119.128 91.6341 119.34 91.5673V93.1357C119.117 93.2358 118.828 93.3193 118.472 93.386C118.116 93.4639 117.743 93.5028 117.354 93.5028C116.842 93.5028 116.375 93.4194 115.952 93.2525C115.541 93.0745 115.207 92.7742 114.951 92.3515C114.707 91.9288 114.584 91.3393 114.584 90.5829V85.8777H113.366V84.96L114.701 84.2259L115.368 82.3071H116.687V84.2926H119.256V85.8777H116.687V90.5662C116.687 90.9889 116.798 91.3059 117.02 91.5173C117.243 91.7175 117.532 91.8176 117.888 91.8176ZM124.8 84.1257C125.612 84.1257 126.307 84.2926 126.885 84.6263C127.475 84.9489 127.931 85.4161 128.254 86.0278C128.576 86.6285 128.737 87.3627 128.737 88.2303V89.2981H122.764C122.786 90.1213 123.014 90.7609 123.448 91.2169C123.882 91.6619 124.483 91.8843 125.25 91.8843C125.84 91.8843 126.363 91.8287 126.819 91.7175C127.286 91.5951 127.764 91.4227 128.254 91.2002V92.8854C127.809 93.0968 127.347 93.2525 126.869 93.3526C126.39 93.4527 125.818 93.5028 125.15 93.5028C124.271 93.5028 123.487 93.3359 122.798 93.0022C122.119 92.6574 121.585 92.1402 121.196 91.4505C120.818 90.7609 120.628 89.9044 120.628 88.881C120.628 87.8465 120.801 86.9789 121.146 86.2781C121.502 85.5662 121.991 85.0323 122.614 84.6764C123.237 84.3093 123.965 84.1257 124.8 84.1257ZM124.8 85.6775C124.244 85.6775 123.787 85.861 123.432 86.2281C123.087 86.584 122.881 87.1179 122.814 87.8298H126.702C126.702 87.4072 126.63 87.0345 126.485 86.7119C126.351 86.3894 126.146 86.1391 125.868 85.9611C125.589 85.772 125.234 85.6775 124.8 85.6775ZM135.596 84.1257C135.729 84.1257 135.885 84.1313 136.063 84.1424C136.241 84.1536 136.391 84.1758 136.514 84.2092L136.33 86.1613C136.23 86.1391 136.096 86.1224 135.93 86.1113C135.774 86.089 135.635 86.0779 135.512 86.0779C135.179 86.0779 134.856 86.1335 134.545 86.2448C134.244 86.3449 133.972 86.5006 133.727 86.7119C133.494 86.9122 133.304 87.1736 133.16 87.4961C133.026 87.8187 132.96 88.2025 132.96 88.6474V93.3359H130.857V84.2926H132.476L132.776 85.861H132.876C133.054 85.5384 133.277 85.2492 133.544 84.9934C133.811 84.7264 134.117 84.5151 134.461 84.3593C134.817 84.2036 135.195 84.1257 135.596 84.1257Z" fill="#181818" />
                        <rect x="154.076" y="77.3015" width="1.1918" height="19.0687" fill="#E3E3E3" />
                        <path d="M179.056 83.2655L188.59 83.2655M188.59 83.2655C188.59 84.6196 189.657 85.7172 190.973 85.7172C192.29 85.7172 193.357 84.6196 193.357 83.2655C193.357 81.9115 192.29 80.8138 190.973 80.8138C189.657 80.8138 188.59 81.9115 188.59 83.2655ZM183.823 89.8034L193.357 89.8034M183.823 89.8034C183.823 91.1574 182.756 92.2551 181.439 92.2551C180.123 92.2551 179.056 91.1574 179.056 89.8034C179.056 88.4494 180.123 87.3517 181.439 87.3517C182.756 87.3517 183.823 88.4494 183.823 89.8034Z" stroke="#666666" stroke-width="1.54933" stroke-linecap="round" stroke-linejoin="round" />
                        <rect x="217.748" y="77.3015" width="1.1918" height="19.0687" fill="#E3E3E3" />
                        <path d="M257.33 89.2493V90.2027C257.33 91.5376 257.33 92.2051 257.07 92.715C256.842 93.1635 256.477 93.5281 256.029 93.7567C255.519 94.0164 254.851 94.0164 253.516 94.0164H246.842C245.507 94.0164 244.84 94.0164 244.33 93.7567C243.882 93.5281 243.517 93.1635 243.288 92.715C243.029 92.2051 243.029 91.5376 243.029 90.2027V89.2493" stroke="#666666" stroke-width="1.54933" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M254.152 83.6876L250.18 79.7149M250.18 79.7149L246.207 83.6876M250.18 79.7149V89.2493" stroke="#666666" stroke-width="1.54933" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M284.073 88.0957L289.5 91.416M289.492 82.2559L284.073 85.5762M293.933 80.9962C293.933 82.3784 292.866 83.4989 291.55 83.4989C290.233 83.4989 289.166 82.3784 289.166 80.9962C289.166 79.6139 290.233 78.4934 291.55 78.4934C292.866 78.4934 293.933 79.6139 293.933 80.9962ZM284.399 86.836C284.399 88.2182 283.332 89.3387 282.015 89.3387C280.699 89.3387 279.632 88.2182 279.632 86.836C279.632 85.4537 280.699 84.3332 282.015 84.3332C283.332 84.3332 284.399 85.4537 284.399 86.836ZM293.933 92.6758C293.933 94.058 292.866 95.1785 291.55 95.1785C290.233 95.1785 289.166 94.058 289.166 92.6758C289.166 91.2935 290.233 90.173 291.55 90.173C292.866 90.173 293.933 91.2935 293.933 92.6758Z" stroke="#666666" stroke-width="1.54933" stroke-linecap="round" stroke-linejoin="round" />
                        <g clip-path="url(#clip1_389_46700)">
                          <path d="M325.769 83.6578H320.684C320.239 83.6578 320.017 83.6578 319.847 83.5712C319.697 83.4951 319.576 83.3735 319.5 83.224C319.413 83.0541 319.413 82.8316 319.413 82.3866V79.6852M327.358 93.9867V88.9017C327.358 88.4568 327.358 88.2343 327.272 88.0643C327.196 87.9148 327.074 87.7933 326.925 87.7171C326.755 87.6305 326.532 87.6305 326.087 87.6305H320.684C320.239 87.6305 320.017 87.6305 319.847 87.7171C319.697 87.7933 319.576 87.9148 319.5 88.0643C319.413 88.2343 319.413 88.4568 319.413 88.9017V93.9867M330.537 84.711V90.173C330.537 91.5079 330.537 92.1754 330.277 92.6853C330.048 93.1338 329.684 93.4984 329.235 93.7269C328.725 93.9867 328.058 93.9867 326.723 93.9867H320.049C318.714 93.9867 318.046 93.9867 317.536 93.7269C317.088 93.4984 316.723 93.1338 316.495 92.6853C316.235 92.1754 316.235 91.5079 316.235 90.173V83.4989C316.235 82.164 316.235 81.4965 316.495 80.9866C316.723 80.5381 317.088 80.1735 317.536 79.945C318.046 79.6852 318.714 79.6852 320.049 79.6852H325.511C325.899 79.6852 326.094 79.6852 326.277 79.7291C326.439 79.768 326.594 79.8322 326.736 79.9193C326.896 80.0176 327.034 80.155 327.309 80.4299L329.792 82.9132C330.067 83.188 330.204 83.3254 330.302 83.4858C330.389 83.6279 330.454 83.7829 330.493 83.9451C330.537 84.128 330.537 84.3223 330.537 84.711Z" stroke="#666666" stroke-width="1.54933" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                      </g>
                    </g>
                    <defs>
                      <filter id="filter0_dd_389_46700" x="-6.48521" y="43.0059" width="425.97" height="303.97" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset dy="4.49704" />
                        <feGaussianBlur stdDeviation="3.37278" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.06 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_389_46700" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset dy="13.4911" />
                        <feGaussianBlur stdDeviation="11.2426" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.08 0" />
                        <feBlend mode="normal" in2="effect1_dropShadow_389_46700" result="effect2_dropShadow_389_46700" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_389_46700" result="shape" />
                      </filter>
                      <filter id="filter1_dd_389_46700" x="158.122" y="266" width="236.756" height="110.878" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="1.56098" operator="erode" in="SourceAlpha" result="effect1_dropShadow_389_46700" />
                        <feOffset dy="3.12195" />
                        <feGaussianBlur stdDeviation="2.34146" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.06 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_389_46700" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feMorphology radius="3.12195" operator="erode" in="SourceAlpha" result="effect2_dropShadow_389_46700" />
                        <feOffset dy="12" />
                        <feGaussianBlur stdDeviation="7" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.490196 0 0 0 0 0.556863 0 0 0 0 0.670588 0 0 0 0.12 0" />
                        <feBlend mode="normal" in2="effect1_dropShadow_389_46700" result="effect2_dropShadow_389_46700" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_389_46700" result="shape" />
                      </filter>
                      <filter id="filter2_d_389_46700" x="-16.8844" y="48.5386" width="387.606" height="91.0561" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset dx="1.80768" dy="7.2307" />
                        <feGaussianBlur stdDeviation="10.8461" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0.117647 0 0 0 0 0.117647 0 0 0 0 0.117647 0 0 0 0.08 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_389_46700" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_389_46700" result="shape" />
                      </filter>
                      <clipPath id="clip0_389_46700">
                        <rect width="400" height="400" fill="white" />
                      </clipPath>
                      <clipPath id="clip1_389_46700">
                        <rect x="309.084" y="72.5344" width="28.6031" height="28.6031" rx="7.15077" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div data-wpr-lazyrender="1" class="elementor-element elementor-element-546d3f98 e-flex e-con-boxed e-con e-parent" data-id="546d3f98" data-element_type="container" data-e-type="container">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-214444f0 e-con-full e-flex e-con e-child" data-id="214444f0" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-24c68a0f e-con-full e-flex e-con e-child" data-id="24c68a0f" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-738f81fc elementor-widget elementor-widget-image" data-id="738f81fc" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
                <div class="elementor-widget-container">
                  <img decoding="async" width="60" height="50" data-src="https://crystalintelligence.com/rohirov/2025/12/quotes.svg" class="attachment-full size-full wp-image-34291 lazyload" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 60px; --smush-placeholder-aspect-ratio: 60/50;" />
                </div>
              </div>
              <div class="elementor-element elementor-element-39bffd8a e-con-full e-flex e-con e-child" data-id="39bffd8a" data-element_type="container" data-e-type="container">
                <div class="elementor-element elementor-element-55c4b080 elementor-widget elementor-widget-image" data-id="55c4b080" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
                  <div class="elementor-widget-container">
                    <img decoding="async" width="84" height="65" data-src="https://crystalintelligence.com/rohirov/2025/12/Politie-Belgium-line.svg" class="attachment-full size-full wp-image-34416 lazyload" alt="" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 84px; --smush-placeholder-aspect-ratio: 84/65;" />
                  </div>
                </div>
                <div class="elementor-element elementor-element-38e3fc8c elementor-widget elementor-widget-testimonial" data-id="38e3fc8c" data-element_type="widget" data-e-type="widget" data-widget_type="testimonial.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-testimonial-wrapper">
                      <div class="elementor-testimonial-content">This year has been unprecedented for the number of crypto-related fraud cases. But we are pleased that our collaboration with Crystal has closed over 50% of our active investigations.</div>

                      <div class="elementor-testimonial-meta">
                        <div class="elementor-testimonial-meta-inner">

                          <div class="elementor-testimonial-details">
                            <div class="elementor-testimonial-name">Gunter Meinen</div>
                            <div class="elementor-testimonial-job">Computer Crime Unit of the Federal Police, Antwerp</div>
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
      <div data-wpr-lazyrender="1" class="elementor-element elementor-element-2d0a7e0 e-flex e-con-boxed e-con e-parent" data-id="2d0a7e0" data-element_type="container" data-e-type="container">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-c94ffb3 e-con-full e-flex e-con e-child" data-id="c94ffb3" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-d484376 elementor-widget elementor-widget-heading" data-id="d484376" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
              <div class="elementor-widget-container">
                <h2 class="elementor-heading-title elementor-size-default">Blockchain forensics &amp; investigation FAQs</h2>
              </div>
            </div>
          </div>
          <div class="elementor-element elementor-element-8055dd2 e-con-full e-flex e-con e-child" data-id="8055dd2" data-element_type="container" data-e-type="container">
            <div class="elementor-element elementor-element-ff373f5 elementor-widget elementor-widget-n-accordion" data-id="ff373f5" data-element_type="widget" data-e-type="widget" data-settings="{&quot;default_state&quot;:&quot;expanded&quot;,&quot;max_items_expended&quot;:&quot;one&quot;,&quot;n_accordion_animation_duration&quot;:{&quot;unit&quot;:&quot;ms&quot;,&quot;size&quot;:400,&quot;sizes&quot;:[]}}" data-widget_type="nested-accordion.default">
              <div class="elementor-widget-container">
                <div class="e-n-accordion" aria-label="Accordion. Open links with Enter or Space, close with Escape, and navigate with Arrow Keys">
                  <details id="e-n-accordion-item-2670" class="e-n-accordion-item" open>
                    <summary class="e-n-accordion-item-title" data-accordion-index="1" tabindex="0" aria-expanded="true" aria-controls="e-n-accordion-item-2670">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> How does Crystal trace funds when criminals use chain-hopping or cross-chain bridges to obscure the trail? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2670" class="elementor-element elementor-element-143d54d e-con-full e-flex e-con e-child" data-id="143d54d" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-b9d27b4 elementor-widget elementor-widget-text-editor" data-id="b9d27b4" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Crystal&#8217;s cross-chain investigation capabilities let you follow funds across multiple blockchains, even when criminals use bridges or chain-hopping to break the trail. Proprietary threat signals detect obfuscation techniques such as mixers, tumblers, and smart contract abuse &#8211; going beyond known typologies to flag behavioral anomalies that traditional tools miss.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2671" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="2" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2671">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> What's the typical timeline for a crypto asset recovery case — and what factors affect the chances of success? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2671" class="elementor-element elementor-element-eea8496 e-con-full e-flex e-con e-child" data-id="eea8496" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-c804d4d elementor-widget elementor-widget-text-editor" data-id="c804d4d" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Most cases follow three stages: initial evaluation, cross-chain tracing, and report delivery. A straightforward case can be completed in hours. Cases involving multiple blockchains, mixing services, or complex obfuscation may take several days.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2672" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="3" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2672">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> If stolen funds have already been converted to fiat or moved off-chain, can Crystal still help trace them? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2672" class="elementor-element elementor-element-004c9d1 e-con-full e-flex e-con e-child" data-id="004c9d1" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-ae2f32a elementor-widget elementor-widget-text-editor" data-id="ae2f32a" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Yes. Crystal combines on-chain tracing with off-chain human intelligence, including field engagement in high-risk jurisdictions and intelligence from the Scam Alert database. The trail does not have to end at a fiat conversion point.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2673" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="4" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2673">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> How does Crystal trace funds routed through mixers or privacy protocols? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2673" class="elementor-element elementor-element-6743515 e-con-full e-flex e-con e-child" data-id="6743515" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-957e93c elementor-widget elementor-widget-text-editor" data-id="957e93c" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Crystal flags mixer activity as part of real-time risk scoring. For deeper investigation, connection path tools let you follow funds hop by hop from source through intermediary addresses to the final cash-out point. Crystal also enriches on-chain data with off-chain intelligence from Scam Alert and field sources in high-risk jurisdictions.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2674" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="5" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2674">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> What kind of evidence does Crystal produce that's actually admissible in criminal or civil court proceedings? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2674" class="elementor-element elementor-element-b266ccf e-con-full e-flex e-con e-child" data-id="b266ccf" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-3a6d45b elementor-widget elementor-widget-text-editor" data-id="3a6d45b" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>We produce audit-ready case reports backed by verified blockchain evidence &#8211; including full transaction traces, entity attribution, wallet clustering data, and a complete timestamped audit trail. Crystal is used by law enforcement agencies and financial regulators, and the platform is ISO 27001 and GDPR compliant with EU-based data governance.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2675" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="6" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2675">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> How does Crystal link a pseudonymous wallet address to a real-world individual or organisation? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2675" class="elementor-element elementor-element-8843e40 e-con-full e-flex e-con e-child" data-id="8843e40" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-8f0abd7 elementor-widget elementor-widget-text-editor" data-id="8f0abd7" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Crystal builds entity attribution through verified data, behavioral analytics, and hyperlocal intelligence gathered from high-risk jurisdictions. Wallet clustering groups addresses belonging to the same entity, while proprietary threat signals identify patterns that reveal connections between pseudonymous addresses and known real-world actors.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2676" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="7" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2676">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> Can Crystal's investigation tools be used by teams with limited blockchain expertise, or is specialist training required? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2676" class="elementor-element elementor-element-5774ae4 e-con-full e-flex e-con e-child" data-id="5774ae4" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-b6e6a02 elementor-widget elementor-widget-text-editor" data-id="b6e6a02" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Crystal Expert is designed to deliver clear, actionable intelligence without requiring deep blockchain expertise. Risk scores, visualisations, and compliance-ready reports present complex on-chain data in a straightforward way. For teams that want to build deeper capability, Crystal offers training programs covering crypto fundamentals, Bitcoin investigations, and Ethereum and DeFi-related cases.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                  <details id="e-n-accordion-item-2677" class="e-n-accordion-item">
                    <summary class="e-n-accordion-item-title" data-accordion-index="8" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-2677">
                      <span class='e-n-accordion-item-title-header'>
                        <h5 class="e-n-accordion-item-title-text"> Can Crystal's visualisation tools map connections across multiple cases or suspects simultaneously? </h5>
                      </span>
                    </summary>
                    <div role="region" aria-labelledby="e-n-accordion-item-2677" class="elementor-element elementor-element-d4ab713 e-con-full e-flex e-con e-child" data-id="d4ab713" data-element_type="container" data-e-type="container">
                      <div class="elementor-element elementor-element-ef07ca9 elementor-widget elementor-widget-text-editor" data-id="ef07ca9" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>Yes. Crystal Expert&#8217;s visualisation tools let you map transaction flows and entity connections across multiple addresses, clusters, and cases at the same time. You can trace funds across chains, identify links between suspects, and build a clear picture of how criminal networks are structured &#8211; all within a single view.</p>
                        </div>
                      </div>
                    </div>
                  </details>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div data-wpr-lazyrender="1" class="elementor-element elementor-element-4c13cf5 e-con-full e-flex e-con e-parent" data-id="4c13cf5" data-element_type="container" data-e-type="container">
        <div class="elementor-element elementor-element-57ab8e8c elementor-widget elementor-widget-spacer" data-id="57ab8e8c" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
          <div class="elementor-widget-container">
            <div class="elementor-spacer">
              <div class="elementor-spacer-inner"></div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-61c4aabf elementor-widget elementor-widget-heading" data-id="61c4aabf" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
          <div class="elementor-widget-container">
            <h3 class="elementor-heading-title elementor-size-default">Crystal’s insights &amp; intelligence</h3>
          </div>
        </div>
        <div class="elementor-element elementor-element-f1dd753 elementor-widget elementor-widget-loop-carousel" data-id="f1dd753" data-element_type="widget" data-e-type="widget" data-settings="{&quot;template_id&quot;:30069,&quot;slides_to_show_laptop&quot;:&quot;4&quot;,&quot;slides_to_scroll_laptop&quot;:&quot;4&quot;,&quot;slides_to_show&quot;:&quot;4&quot;,&quot;offset_sides&quot;:&quot;right&quot;,&quot;autoplay_speed&quot;:2500,&quot;offset_width_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0,&quot;sizes&quot;:[]},&quot;slides_to_show_mobile_extra&quot;:&quot;1&quot;,&quot;_skin&quot;:&quot;post&quot;,&quot;slides_to_show_widescreen&quot;:&quot;3&quot;,&quot;slides_to_show_tablet_extra&quot;:&quot;3&quot;,&quot;slides_to_show_tablet&quot;:&quot;2&quot;,&quot;slides_to_show_mobile&quot;:&quot;1&quot;,&quot;slides_to_scroll&quot;:&quot;1&quot;,&quot;edit_handle_selector&quot;:&quot;.elementor-loop-container&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;pause_on_interaction&quot;:&quot;yes&quot;,&quot;infinite&quot;:&quot;yes&quot;,&quot;speed&quot;:500,&quot;offset_width&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:80,&quot;sizes&quot;:[]},&quot;offset_width_widescreen&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;offset_width_laptop&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;offset_width_tablet_extra&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;offset_width_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;offset_width_mobile_extra&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:10,&quot;sizes&quot;:[]},&quot;image_spacing_custom_widescreen&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom_laptop&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom_tablet_extra&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom_mobile_extra&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;image_spacing_custom_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}" loading="eager" data-widget_type="loop-carousel.post">
          <div class="elementor-widget-container">
            <div class="swiper elementor-loop-container elementor-grid" role="list" dir="ltr">
              <div class="swiper-wrapper" aria-live="off">
                <link rel='stylesheet' href='../licuvar/cache/wph/ff0e06ee.css' media='all' />
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38309 post-38309 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8.png" class="attachment-full size-full wp-image-38311 lazyload" alt="Stablecoin blog" data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-8-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">The yield you&#8217;re sold, and the yield you get</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 23, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Stablecoin</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../stablecoin/the-yield-youre-sold-and-the-yield-you-get/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38298 post-38298 post type-post status-publish format-standard has-post-thumbnail hentry category-explainers" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color-1.png" class="attachment-full size-full wp-image-38299 lazyload" alt="how to pick : blockchain analytics tools" data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">What to look for in a blockchain analytics platform</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 23, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Explainers</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../explainers/what-to-look-for-in-a-blockchain-analytics-platform/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38278 post-38278 post type-post status-publish format-standard has-post-thumbnail hentry category-micar-insights category-thought-leadership" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7.png" class="attachment-full size-full wp-image-38289 lazyload" alt="mica blog crystal" data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-7-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">Missed the MiCA licensing deadline? What now?</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 21, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">MiCAR insights</span>, <span class="elementor-post-info__terms-list-item">Thought Leadership</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../thought-leadership/missed-the-mica-licensing-deadline-what-now/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38174 post-38174 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color.png" class="attachment-full size-full wp-image-38175 lazyload" alt="Crystal Foresight traces the $11.5B stablecoin supply decline through mid-July 2026: which coins shrank, which grew, and the reasons behind each move." data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">What drove the stablecoin supply down</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 16, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Stablecoin</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../stablecoin/what-drove-the-stablecoin-supply-down/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38115 post-38115 post type-post status-publish format-standard has-post-thumbnail hentry category-crypto-regulations" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1.png" class="attachment-full size-full wp-image-38116 lazyload" alt="Texas crypto crime, regulation, and the enforcement gap" data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">Texas crypto crime, regulation, and the enforcement gap</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 15, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Crypto Regulations</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../crypto-regulations/texas-crypto-crime-regulation-and-the-enforcement-gap/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-38032 post-38032 post type-post status-publish format-standard has-post-thumbnail hentry category-investigations category-news" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-color-2.png" class="attachment-full size-full wp-image-38034 lazyload" alt="Tommy Robinson memecoin" data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-color-2.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-color-2-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">The Patriotic Bull and the wallets that cashed out</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 8, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Investigations</span>, <span class="elementor-post-info__terms-list-item">News</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../investigations/tommy-robinson-patriotic-bull-memecoin-investigation/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-37906 post-37906 post type-post status-publish format-standard has-post-thumbnail hentry category-crypto-regulations" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono.png" class="attachment-full size-full wp-image-37907 lazyload" alt="Three stablecoin regulatory shifts landed at once across the UK, US and EU. Here&apos;s what each one demands of your crypto transaction monitoring setup. Read now." data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">Three stablecoin rule changes and what they demand</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 8, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Crypto Regulations</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../crypto-regulations/three-stablecoin-rule-changes-and-what-they-demand/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div data-elementor-type="loop-item" data-elementor-id="30069" class="elementor elementor-30069 swiper-slide e-loop-item e-loop-item-37920 post-37920 post type-post status-publish format-standard has-post-thumbnail hentry category-stablecoin" data-elementor-post-type="elementor_library" role="group" aria-roledescription="slide" data-custom-edit-handle="1">
                  <div class="elementor-element elementor-element-afda190 e-flex e-con-boxed e-con e-parent" data-id="afda190" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                    <div class="e-con-inner">
                      <div class="elementor-element elementor-element-ba0fb29 elementor-widget elementor-widget-theme-post-featured-image elementor-widget-image" data-id="ba0fb29" data-element_type="widget" data-e-type="widget" loading="eager" data-widget_type="theme-post-featured-image.default">
                        <div class="elementor-widget-container">
                          <img decoding="async" width="1244" height="628" data-src="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1.png" class="attachment-full size-full wp-image-37921 lazyload" alt="On-chain analysis of 18 months of stablecoin DEX trading shows automated systems run 65% of volume - and why that changes how you read the market." data-srcset="https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1.png 1244w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-300x151.png 300w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-1024x517.png 1024w, https://crystalintelligence.com/rohirov/2026/07/Blog-mono-1-768x388.png 768w" data-sizes="(max-width: 1244px) 100vw, 1244px" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" style="--smush-placeholder-width: 1244px; --smush-placeholder-aspect-ratio: 1244/628;" />
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-39a6844 elementor-widget elementor-widget-theme-post-title elementor-page-title elementor-widget-heading" data-id="39a6844" data-element_type="widget" data-e-type="widget" data-widget_type="theme-post-title.default">
                        <div class="elementor-widget-container">
                          <h5 class="elementor-heading-title elementor-size-default">Who actually trades stablecoins on a DEX</h5>
                        </div>
                      </div>
                      <div class="elementor-element elementor-element-27a7b6a e-con-full e-flex e-con e-child" data-id="27a7b6a" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-ccffc40 elementor-widget elementor-widget-post-info" data-id="ccffc40" data-element_type="widget" data-e-type="widget" data-widget_type="post-info.default">
                          <div class="elementor-widget-container">
                            <ul class="elementor-inline-items elementor-icon-list-items elementor-post-info">
                              <li class="elementor-icon-list-item elementor-repeater-item-8ec0419 elementor-inline-item" itemprop="datePublished">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-date">
                                  <time>July 1, 2026</time> </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-2edba54 elementor-inline-item">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-custom">
                                  | </span>
                              </li>
                              <li class="elementor-icon-list-item elementor-repeater-item-158a8f3 elementor-inline-item" itemprop="about">
                                <span class="elementor-icon-list-text elementor-post-info__item elementor-post-info__item--type-terms">
                                  <span class="elementor-post-info__terms-list">
                                    <span class="elementor-post-info__terms-list-item">Stablecoin</span> </span>
                                </span>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="elementor-element elementor-element-a6d5c97 elementor-widget elementor-widget-button" data-id="a6d5c97" data-element_type="widget" data-e-type="widget" data-widget_type="button.default">
                          <div class="elementor-widget-container">
                            <div class="elementor-button-wrapper">
                              <a class="elementor-button elementor-button-link elementor-size-sm" href="../stablecoin/who-actually-trades-stablecoins-on-a-dex/index.html">
                                <span class="elementor-button-content-wrapper">
                                  <span class="elementor-button-icon">
                                    <i aria-hidden="true" class="crystalicon crystal-iconarrow-right"></i> </span>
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
        <div class="elementor-element elementor-element-69bdf2fc elementor-widget elementor-widget-spacer" data-id="69bdf2fc" data-element_type="widget" data-e-type="widget" data-widget_type="spacer.default">
          <div class="elementor-widget-container">
            <div class="elementor-spacer">
              <div class="elementor-spacer-inner"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <footer data-elementor-type="footer" data-elementor-id="34236" class="elementor elementor-34236 elementor-location-footer" data-elementor-post-type="elementor_library">
      <footer class="elementor-element elementor-element-2211182 e-flex e-con-boxed e-con e-parent" data-id="2211182" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="e-con-inner">
          <div class="elementor-element elementor-element-f83fc52 elementor-widget elementor-widget-html" data-id="f83fc52" data-element_type="widget" data-e-type="widget" data-widget_type="html.default">
            <div class="elementor-widget-container">
              <link rel='stylesheet' href='../licuvar/cache/wph/44136763.css' media='all' />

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
         <?php include('import/footer.php'); ?>
        </div>
      </footer>
    </footer>

    <script type="speculationrules">
      {"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/jasabil/*","/rohirov/*","/licuvar/*","/visived/*","/licuvar/themes/Crystal/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"eager"}]}
</script>
    <div class='asp_hidden_data' id="asp_hidden_data" style="display: none !important;">
      <svg style="position:absolute" height="0" width="0">
        <filter id="aspblur">
          <feGaussianBlur in="SourceGraphic" stdDeviation="4" />
        </filter>
      </svg>
      <svg style="position:absolute" height="0" width="0">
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
    <link rel="stylesheet" id="widget-post-info-css" href="../licuvar/cache/wph/ffa123d1.css" media="all">
    <link rel="stylesheet" id="elementor-icons-crystal-css" href="../licuvar/cache/wph/79088bbc.css" media="all">
    <script id="leadin-script-loader-js-js-extra">
      var leadin_wordpress = {
        "userRole": "visitor",
        "pageType": "page",
        "leadinPluginVersion": "11.3.65"
      };
      //# sourceURL=leadin-script-loader-js-js-extra
    </script>
    <script type="text/rocketlazyloadscript" data-minify="1" id="leadin-script-loader-js-js" data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/143158999.js?ver=1784647508"></script>
    <script type="text/rocketlazyloadscript" id="rocket-browser-checker-js-after">
      "use strict";var _createClass=function(){function defineProperties(target,props){for(var i=0;i<props.length;i++){var descriptor=props[i];descriptor.enumerable=descriptor.enumerable||!1,descriptor.configurable=!0,"value"in descriptor&&(descriptor.writable=!0),Object.defineProperty(target,descriptor.key,descriptor)}}return function(Constructor,protoProps,staticProps){return protoProps&&defineProperties(Constructor.prototype,protoProps),staticProps&&defineProperties(Constructor,staticProps),Constructor}}();function _classCallCheck(instance,Constructor){if(!(instance instanceof Constructor))throw new TypeError("Cannot call a class as a function")}var RocketBrowserCompatibilityChecker=function(){function RocketBrowserCompatibilityChecker(options){_classCallCheck(this,RocketBrowserCompatibilityChecker),this.passiveSupported=!1,this._checkPassiveOption(this),this.options=!!this.passiveSupported&&options}return _createClass(RocketBrowserCompatibilityChecker,[{key:"_checkPassiveOption",value:function(self){try{var options={get passive(){return!(self.passiveSupported=!0)}};window.addEventListener("test",null,options),window.removeEventListener("test",null,options)}catch(err){self.passiveSupported=!1}}},{key:"initRequestIdleCallback",value:function(){!1 in window&&(window.requestIdleCallback=function(cb){var start=Date.now();return setTimeout(function(){cb({didTimeout:!1,timeRemaining:function(){return Math.max(0,50-(Date.now()-start))}})},1)}),!1 in window&&(window.cancelIdleCallback=function(id){return clearTimeout(id)})}},{key:"isDataSaverModeOn",value:function(){return"connection"in navigator&&!0===navigator.connection.saveData}},{key:"supportsLinkPrefetch",value:function(){var elem=document.createElement("link");return elem.relList&&elem.relList.supports&&elem.relList.supports("prefetch")&&window.IntersectionObserver&&"isIntersecting"in IntersectionObserverEntry.prototype}},{key:"isSlowConnection",value:function(){return"connection"in navigator&&"effectiveType"in navigator.connection&&("2g"===navigator.connection.effectiveType||"slow-2g"===navigator.connection.effectiveType)}}]),RocketBrowserCompatibilityChecker}();
//# sourceURL=rocket-browser-checker-js-after
</script>
    <script id="rocket-preload-links-js-extra">
      var RocketPreloadLinksConfig = {
        "excludeUris": "/(?:.+/)?feed(?:/(?:.+/?)?)?$|/(?:.+/)?embed/|/(index.php/)?(.*)dacomuf(/.*|$)|/refer/|/go/|/recommend/|/recommends/",
        "usesTrailingSlash": "1",
        "imageExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php",
        "fileExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif|pdf|doc|docx|xls|xlsx|php|html|htm",
        "siteUrl": "https://crystalintelligence.com",
        "onHoverDelay": "100",
        "rateThrottle": "3"
      };
      //# sourceURL=rocket-preload-links-js-extra
    </script>
    <script type="text/rocketlazyloadscript" id="rocket-preload-links-js-after">
      (function() {
"use strict";var r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e},e=function(){function i(e,t){for(var n=0;n<t.length;n++){var i=t[n];i.enumerable=i.enumerable||!1,i.configurable=!0,"value"in i&&(i.writable=!0),Object.defineProperty(e,i.key,i)}}return function(e,t,n){return t&&i(e.prototype,t),n&&i(e,n),e}}();function i(e,t){if(!(e instanceof t))throw new TypeError("Cannot call a class as a function")}var t=function(){function n(e,t){i(this,n),this.browser=e,this.config=t,this.options=this.browser.options,this.prefetched=new Set,this.eventTime=null,this.threshold=1111,this.numOnHover=0}return e(n,[{key:"init",value:function(){!this.browser.supportsLinkPrefetch()||this.browser.isDataSaverModeOn()||this.browser.isSlowConnection()||(this.regex={excludeUris:RegExp(this.config.excludeUris,"i"),images:RegExp(".("+this.config.imageExt+")$","i"),fileExt:RegExp(".("+this.config.fileExt+")$","i")},this._initListeners(this))}},{key:"_initListeners",value:function(e){-1<this.config.onHoverDelay&&document.addEventListener("mouseover",e.listener.bind(e),e.listenerOptions),document.addEventListener("mousedown",e.listener.bind(e),e.listenerOptions),document.addEventListener("touchstart",e.listener.bind(e),e.listenerOptions)}},{key:"listener",value:function(e){var t=e.target.closest("a"),n=this._prepareUrl(t);if(null!==n)switch(e.type){case"mousedown":case"touchstart":this._addPrefetchLink(n);break;case"mouseover":this._earlyPrefetch(t,n,"mouseout")}}},{key:"_earlyPrefetch",value:function(t,e,n){var i=this,r=setTimeout(function(){if(r=null,0===i.numOnHover)setTimeout(function(){return i.numOnHover=0},1e3);else if(i.numOnHover>i.config.rateThrottle)return;i.numOnHover++,i._addPrefetchLink(e)},this.config.onHoverDelay);t.addEventListener(n,function e(){t.removeEventListener(n,e,{passive:!0}),null!==r&&(clearTimeout(r),r=null)},{passive:!0})}},{key:"_addPrefetchLink",value:function(i){return this.prefetched.add(i.href),new Promise(function(e,t){var n=document.createElement("link");n.rel="prefetch",n.href=i.href,n.onload=e,n.onerror=t,document.head.appendChild(n)}).catch(function(){})}},{key:"_prepareUrl",value:function(e){if(null===e||"object"!==(void 0===e?"undefined":r(e))||!1 in e||-1===["http:","https:"].indexOf(e.protocol))return null;var t=e.href.substring(0,this.config.siteUrl.length),n=this._getPathname(e.href,t),i={original:e.href,protocol:e.protocol,origin:t,pathname:n,href:t+n};return this._isLinkOk(i)?i:null}},{key:"_getPathname",value:function(e,t){var n=t?e.substring(this.config.siteUrl.length):e;return n.startsWith("../index.html")||(n="/"+n),this._shouldAddTrailingSlash(n)?n+"/":n}},{key:"_shouldAddTrailingSlash",value:function(e){return this.config.usesTrailingSlash&&!e.endsWith("../index.html")&&!this.regex.fileExt.test(e)}},{key:"_isLinkOk",value:function(e){return null!==e&&"object"===(void 0===e?"undefined":r(e))&&(!this.prefetched.has(e.href)&&e.origin===this.config.siteUrl&&-1===e.href.indexOf("?")&&-1===e.href.indexOf("#")&&!this.regex.excludeUris.test(e.href)&&!this.regex.images.test(e.href))}}],[{key:"run",value:function(){"undefined"!=typeof RocketPreloadLinksConfig&&new n(new RocketBrowserCompatibilityChecker({capture:!0,passive:!0}),RocketPreloadLinksConfig).init()}}]),n}();t.run();
}());

//# sourceURL=rocket-preload-links-js-after
</script>
    <script type="text/rocketlazyloadscript" data-minify="1" id="swiper-js-js" data-rocket-src="https://crystalintelligence.com/licuvar/cache/min/1/npm/swiper@11/swiper-bundle.min.js?ver=1784647508"></script>
    <script type="text/rocketlazyloadscript" id="elementor-webpack-runtime-js" data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/webpack.runtime.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="elementor-frontend-modules-js" data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/frontend-modules.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="jquery-ui-core-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/jquery/ui/core.min.js?ver=1.13.3"></script>
    <script type="text/rocketlazyloadscript" id="elementor-frontend-js-before">
      var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnX":"Share on X","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":482,"lg":1026,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":481,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":769,"default_value":880,"direction":"max","is_enabled":true},"tablet":{"label":"Tablet Portrait","value":1025,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1439,"default_value":1200,"direction":"max","is_enabled":true},"laptop":{"label":"Laptop","value":1919,"default_value":1366,"direction":"max","is_enabled":true},"widescreen":{"label":"Widescreen","value":1920,"default_value":2400,"direction":"min","is_enabled":true}},
"hasCustomBreakpoints":true},"version":"4.2.0","is_static":false,"experimentalFeatures":{"e_font_icon_svg":true,"additional_custom_breakpoints":true,"container":true,"e_panel_promotions":true,"theme_builder_v2":true,"nested-elements":true,"global_classes_should_enforce_capabilities":true,"e_variables":true,"e_opt_in_v4_page":true,"e_components":true,"e_interactions":true,"e_widget_creation":true,"import-export-customization":true,"e_pro_atomic_form":true,"e_pro_collection_loop":true,"mega-menu":true,"e_pro_variables":true,"e_pro_interactions":true},"urls":{"assets":"https:\/\/crystalintelligence.com\/visived\/elementor\/assets\/","ajaxurl":"https:\/\/crystalintelligence.com\/magiqih","uploadUrl":"https:\/\/crystalintelligence.com\/rohirov"},"nonces":{"floatingButtonsClickTracking":"b9322edb3f","atomicFormsSendForm":"2c934cf1cc"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"active_breakpoints":["viewport_mobile","viewport_mobile_extra","viewport_tablet","viewport_tablet_extra","viewport_laptop","viewport_widescreen"],"viewport_mobile":"481","viewport_tablet":"1025","viewport_tablet_extra":"1439","viewport_laptop":"1919","viewport_widescreen":"1920","body_background_background":"classic","viewport_mobile_extra":"769","global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description"},"post":{"id":25320,"title":"Crypto%20investigation%20tool%20for%20Law%2C%20Government%20and%20Investigators","excerpt":"","featuredImage":"https:\/\/crystalintelligence.com\/rohirov\/2026\/03\/19-1-1024x576.jpg"}};
//# sourceURL=elementor-frontend-js-before
</script>
    <script type="text/rocketlazyloadscript" id="elementor-frontend-js" data-rocket-src="https://crystalintelligence.com/visived/elementor/assets/js/frontend.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="smartmenus-js" data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/lib/smartmenus/jquery.smartmenus.min.js?ver=1.2.1"></script>
    <script type="text/rocketlazyloadscript" id="e-sticky-js" data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/lib/sticky/jquery.sticky.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="imagesloaded-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/imagesloaded.min.js?ver=5.0.0"></script>
    <script data-cookieconsent="ignore" id="smush-lazy-load-js" src="../visived/wp-smush-pro/app/assets/js/smush-lazy-load.min5d63.js?ver=3.17.1"></script>
    <script type="text/rocketlazyloadscript" id="elementor-pro-webpack-runtime-js" data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/webpack-pro.runtime.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="wp-hooks-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/dist/hooks.min.js?ver=7496969728ca0f95732d"></script>
    <script type="text/rocketlazyloadscript" id="wp-i18n-js" data-rocket-src="https://crystalintelligence.com/tigubiv/js/dist/i18n.min.js?ver=781d11515ad3d91786ec"></script>
    <script type="text/rocketlazyloadscript" id="wp-i18n-js-after">
      wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );
//# sourceURL=wp-i18n-js-after
</script>
    <script type="text/rocketlazyloadscript" id="elementor-pro-frontend-js-before">
      var ElementorProFrontendConfig = {"ajaxurl":"https:\/\/crystalintelligence.com\/magiqih","nonce":"daa7588a9e","urls":{"assets":"https:\/\/crystalintelligence.com\/visived\/elementor-pro\/assets\/","rest":"https:\/\/crystalintelligence.com\/dacomuf\/"},"settings":{"lazy_load_background_images":true},"popup":{"hasPopUps":false},"shareButtonsNetworks":{"facebook":{"title":"Facebook","has_counter":true},"twitter":{"title":"Twitter"},"linkedin":{"title":"LinkedIn","has_counter":true},"pinterest":{"title":"Pinterest","has_counter":true},"reddit":{"title":"Reddit","has_counter":true},"vk":{"title":"VK","has_counter":true},"odnoklassniki":{"title":"OK","has_counter":true},"tumblr":{"title":"Tumblr"},"digg":{"title":"Digg"},"skype":{"title":"Skype"},"stumbleupon":{"title":"StumbleUpon","has_counter":true},"mix":{"title":"Mix"},"telegram":{"title":"Telegram"},"pocket":{"title":"Pocket","has_counter":true},"xing":{"title":"XING","has_counter":true},"whatsapp":{"title":"WhatsApp"},"email":{"title":"Email"},"print":{"title":"Print"},"x-twitter":{"title":"X"},"threads":{"title":"Threads"}},
"facebook_sdk":{"lang":"en_US","app_id":""},"lottie":{"defaultAnimationUrl":"https:\/\/crystalintelligence.com\/visived\/elementor-pro\/modules\/lottie\/assets\/animations\/default.json"}};
//# sourceURL=elementor-pro-frontend-js-before
</script>
    <script type="text/rocketlazyloadscript" id="elementor-pro-frontend-js" data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/frontend.min.js?ver=4.2.0"></script>
    <script type="text/rocketlazyloadscript" id="pro-elements-handlers-js" data-rocket-src="https://crystalintelligence.com/visived/elementor-pro/assets/js/elements-handlers.min.js?ver=4.2.0"></script>
    <link rel='stylesheet' href='../licuvar/cache/wph/d378a3c5.css' media='all' />

    <script type="text/rocketlazyloadscript" data-rocket-type='text/javascript'>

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

    <link rel='stylesheet' href='../licuvar/cache/wph/83ca647e.css' media='all' />

    <meta name="google-site-verification" content="10lZAPhxtKLU3bBUiaOSBt-rnJW5QCP1YzcFYA5-RQk" />
    <script type="text/rocketlazyloadscript" id="clearout-js-widget" data-rocket-src="https://clearout.io/jswidget/a77b0b1d41412f389c1243f9d37193a8" async></script>
    <link rel='stylesheet' href='../licuvar/cache/wph/6ca406fa.css' media='all' />
    <link rel='stylesheet' href='../licuvar/cache/wph/2d489c50.css' media='all' />

    <script type="text/rocketlazyloadscript"> let _i_, _f_ = false;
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
        _path = (window.location.pathname).replaceAll("../index.html", "");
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
      "index.html",
      "../crypto-compliance-solution/index.html"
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
            this.deviceMode = document.createElement("span"), this.deviceMode.id = "elementor-device-mode-wpr", this.deviceMode.setAttribute("class", "elementor-screen-only"), document.body.appendChild(this.deviceMode)
          }
          t() {
            let t = getComputedStyle(this.deviceMode, ":after").content.replace(/"/g, "");
            this.animationSettingKeys = this.i(t), document.querySelectorAll(".elementor-invisible[data-settings]").forEach(t => {
              const e = t.getBoundingClientRect();
              if (e.bottom >= 0 && e.top <= window.innerHeight) try {
                this.o(t)
              } catch (t) {}
            })
          }
          o(t) {
            const e = JSON.parse(t.dataset.settings),
              i = e.m || e.animation_delay || 0,
              n = e[this.animationSettingKeys.find(t => e[t])];
            if ("none" === n) return void t.classList.remove("elementor-invisible");
            t.classList.remove(n), this.currentAnimation && t.classList.remove(this.currentAnimation), this.currentAnimation = n;
            let o = setTimeout(() => {
              t.classList.remove("elementor-invisible"), t.classList.add("animated", n), this.l(t, e)
            }, i);
            window.addEventListener("rocket-startLoading", function() {
              clearTimeout(o)
            })
          }
          i(t = "mobile") {
            const e = [""];
            switch (t) {
              case "mobile":
                e.unshift("_mobile");
              case "tablet":
                e.unshift("_tablet");
              case "desktop":
                e.unshift("_desktop")
            }
            const i = [];
            return ["animation", "_animation"].forEach(t => {
              e.forEach(e => {
                i.push(t + e)
              })
            }), i
          }
          l(t, e) {
            this.i().forEach(t => delete e[t]), t.dataset.settings = JSON.stringify(e)
          }
          static run() {
            const t = new RocketElementorPreload;
            requestAnimationFrame(t.t.bind(t))
          }
        }
        document.addEventListener("DOMContentLoaded", RocketElementorPreload.run)
      })();
    </script>
    <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/v4513226cdae34746b4dedf0b4dfa099e1781791509496" integrity="sha512-ZE9pZaUXND66v380QUtch/5sE9tPFh2zg45pR2PB0CVkCtOREv2AJKkSidISWkysEuQ0EH8faUU5du78bx87UQ==" data-cf-beacon='{"version":"2024.11.0","token":"5949ac8cbcb74f19a15238bb5f17e105"}' crossorigin="anonymous"></script>
  </body>

  <!-- Mirrored from crystalintelligence.com/crypto-investigation-tool/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 27 Jul 2026 13:17:55 GMT -->

</html>

<!-- Cached for great performance - Debug: cached@1784885793 -->