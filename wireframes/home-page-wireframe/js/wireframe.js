(function () {
    var header = document.getElementById("site-header");
    var hero = document.getElementById("site-hero");
    var toggle = document.querySelector(".menu-toggle");
    var mobileMenu = document.getElementById("mobile-menu");
    var faqButtons = document.querySelectorAll(".faq-item button");
    var productToggle = document.getElementById("product-menu-toggle");
    var resourcesToggle = document.getElementById("resources-menu-toggle");
    var productMenu = document.getElementById("product-mega-menu");
    var resourcesMenu = document.getElementById("resources-nav-menu");
    var playButton = document.getElementById("dashboard-play");
    var video = document.getElementById("dashboard-video");
    var laptop = document.querySelector(".laptop");

    function setHeaderState() {
        if (!header || !hero) {
            return;
        }

        var menuOpen = header.classList.contains("is-menu-open");
        var heroBottom = hero.getBoundingClientRect().bottom;
        var overHero = heroBottom > header.offsetHeight + 8;
        header.classList.toggle("is-solid", !overHero && !menuOpen);
    }

    function closeMobileMenu() {
        if (!toggle || !mobileMenu) {
            return;
        }

        toggle.setAttribute("aria-expanded", "false");
        mobileMenu.classList.remove("is-open");
        mobileMenu.hidden = true;
        document.body.style.overflow = "";
        document.body.classList.remove("menu-open");
    }

    function openMobileMenu() {
        if (!toggle || !mobileMenu) {
            return;
        }

        toggle.setAttribute("aria-expanded", "true");
        mobileMenu.hidden = false;
        mobileMenu.classList.add("is-open");
        document.body.style.overflow = "hidden";
        document.body.classList.add("menu-open");
    }

    function closeDesktopMenus() {
        [productToggle, resourcesToggle].forEach(function (button) {
            if (button) {
                button.setAttribute("aria-expanded", "false");
            }
        });
        [productMenu, resourcesMenu].forEach(function (menu) {
            if (menu) {
                menu.classList.remove("is-open");
                menu.hidden = true;
            }
        });
        if (header) {
            header.classList.remove("is-menu-open");
        }
        document.body.classList.remove("menu-open");
        setHeaderState();
    }

    function openDesktopMenu(button, menu) {
        closeDesktopMenus();
        if (!button || !menu || !header) {
            return;
        }
        button.setAttribute("aria-expanded", "true");
        menu.hidden = false;
        menu.classList.add("is-open");
        header.classList.add("is-menu-open");
        header.classList.remove("is-solid");
        document.body.classList.add("menu-open");
    }

    function bindMenu(button, menu) {
        if (!button || !menu) {
            return;
        }
        button.addEventListener("click", function () {
            var expanded = button.getAttribute("aria-expanded") === "true";
            if (expanded) {
                closeDesktopMenus();
            } else {
                openDesktopMenu(button, menu);
            }
        });
        menu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeDesktopMenus);
        });
    }

    if (toggle && mobileMenu) {
        toggle.addEventListener("click", function () {
            var expanded = toggle.getAttribute("aria-expanded") === "true";
            if (expanded) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        mobileMenu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeMobileMenu);
        });
    }

    bindMenu(productToggle, productMenu);
    bindMenu(resourcesToggle, resourcesMenu);

    document.querySelectorAll("[data-close-menus]").forEach(function (el) {
        el.addEventListener("click", closeDesktopMenus);
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeDesktopMenus();
            closeMobileMenu();
        }
    });

    faqButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            var item = button.closest(".faq-item");
            var expanded = button.getAttribute("aria-expanded") === "true";
            var icon = button.querySelector(".faq-item__icon");

            faqButtons.forEach(function (other) {
                var otherItem = other.closest(".faq-item");
                var otherIcon = other.querySelector(".faq-item__icon");
                other.setAttribute("aria-expanded", "false");
                if (otherItem) {
                    otherItem.classList.remove("is-open");
                }
                if (otherIcon) {
                    otherIcon.textContent = "+";
                }
            });

            if (!expanded && item) {
                button.setAttribute("aria-expanded", "true");
                item.classList.add("is-open");
                if (icon) {
                    icon.textContent = "−";
                }
            }
        });
    });

    if (playButton && video && laptop) {
        playButton.addEventListener("click", function () {
            laptop.classList.add("is-playing");
            video.hidden = false;
            var playPromise = video.play();
            if (playPromise && typeof playPromise.catch === "function") {
                playPromise.catch(function () {
                    video.controls = true;
                });
            }
        });

        video.addEventListener("ended", function () {
            laptop.classList.remove("is-playing");
            video.hidden = true;
            video.currentTime = 0;
        });
    }

    window.addEventListener("scroll", setHeaderState, { passive: true });
    window.addEventListener("resize", function () {
        setHeaderState();
        if (window.innerWidth >= 1024) {
            closeMobileMenu();
        } else {
            closeDesktopMenus();
        }
    });

    var consultForm = document.getElementById("consult-form");
    var consultSuccess = document.getElementById("consult-success");
    if (consultForm) {
        consultForm.addEventListener("submit", function (event) {
            event.preventDefault();
            if (!consultForm.checkValidity()) {
                consultForm.reportValidity();
                return;
            }
            if (consultSuccess) {
                consultSuccess.hidden = false;
            }
            consultForm.reset();
            var consent = document.getElementById("consult-consent");
            if (consent) {
                consent.checked = true;
            }
        });
    }

    setHeaderState();

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    function showWowContent() {
        document.querySelectorAll(".wow").forEach(function (el) {
            el.style.visibility = "visible";
            el.style.animation = "none";
        });
        document.body.classList.add("is-reduced-motion");
    }

    function animateCounter(counter) {
        var target = parseInt(counter.getAttribute("data-count"), 10);
        var duration = parseInt(counter.getAttribute("data-duration") || "800", 10);
        var fps = 60;
        var totalFrames = Math.max(Math.round((duration / 1000) * fps), 1);
        var current = 0;
        var increment = Math.max(Math.ceil(target / totalFrames), 1);

        function update() {
            current += increment;
            if (current >= target) {
                counter.textContent = String(target);
            } else {
                counter.textContent = String(current);
                window.requestAnimationFrame(update);
            }
        }

        update();
    }

    function startCounters() {
        var counters = document.querySelectorAll(".counter");
        if (!counters.length) {
            return;
        }

        if (reduceMotion.matches || typeof IntersectionObserver !== "function") {
            counters.forEach(function (counter) {
                counter.textContent = counter.getAttribute("data-count") || counter.textContent;
            });
            return;
        }

        counters.forEach(function (counter) {
            counter.textContent = "0";
        });

        var observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    }

    function clearWowInlineAnimation(el) {
        el.style.removeProperty("animation-name");
        el.style.removeProperty("animation-duration");
        el.style.removeProperty("animation-delay");
        el.style.removeProperty("-webkit-animation-name");
        el.style.removeProperty("-webkit-animation-duration");
        el.style.removeProperty("-webkit-animation-delay");
        el.classList.remove("animated");
    }

    function restoreHeroIdleMotion() {
        document.querySelectorAll(".hero-float, .hero-badge").forEach(function (el) {
            var delay = parseFloat(el.getAttribute("data-wow-delay") || "0") * 1000;
            var duration = parseFloat(el.getAttribute("data-wow-duration") || "0.9") * 1000;

            function finish() {
                clearWowInlineAnimation(el);
            }

            el.addEventListener("animationend", function (event) {
                if (event.target === el) {
                    finish();
                }
            });

            window.setTimeout(finish, delay + duration + 80);
        });
    }

    function startWow() {
        if (reduceMotion.matches || typeof WOW !== "function") {
            showWowContent();
            return;
        }

        document.body.classList.remove("is-reduced-motion");
        new WOW().init();
        restoreHeroIdleMotion();
    }

    function startGenieGuide() {
        var genie = document.getElementById("genie-guide");
        if (!genie) {
            return;
        }

        var sections = document.querySelectorAll("main section[id]");
        var currentX = 0;
        var currentY = 0;
        var targetX = 0;
        var targetY = 0;
        var pose = "is-sit";
        var layer = "front";
        var facingLeft = false;
        var poseClasses = ["is-sit", "is-perch", "is-dance", "is-travel"];

        function clamp(value, min, max) {
            return Math.min(Math.max(value, min), max);
        }

        function lerp(a, b, t) {
            return a + (b - a) * t;
        }

        function viewSize() {
            return {
                w: document.documentElement.clientWidth,
                h: window.innerHeight
            };
        }

        function genieSize() {
            var viewW = viewSize().w;
            if (viewW >= 1280) {
                return 104;
            }
            if (viewW >= 768) {
                return 84;
            }
            return 62;
        }

        function layoutGenie() {
            genie.style.width = genieSize() + "px";
            genie.style.right = "auto";
        }

        function rectOf(selector, root) {
            var el = (root || document).querySelector(selector);
            return el ? el.getBoundingClientRect() : null;
        }

        function clonePoint(point) {
            return {
                x: point.x,
                y: point.y,
                pose: point.pose,
                layer: point.layer,
                side: point.side
            };
        }

        function gapRect(firstCard, secondCard) {
            var first = firstCard.getBoundingClientRect();
            var second = secondCard.getBoundingClientRect();
            var mid = (first.right + second.left) / 2;
            return {
                left: mid,
                right: mid,
                top: Math.min(first.top, second.top),
                bottom: Math.min(first.bottom, second.bottom),
                width: 0,
                height: Math.min(first.height, second.height)
            };
        }

        function cardsAreSideBySide(firstCard, secondCard) {
            if (!firstCard || !secondCard) {
                return false;
            }
            return firstCard.getBoundingClientRect().right <= secondCard.getBoundingClientRect().left + 12;
        }

        function perch(rect, anchor, layerName, poseName) {
            var size = genie.offsetWidth || genieSize();
            var height = genie.offsetHeight || size * 1.25;
            var headerH = header ? header.offsetHeight : 76;
            var view = viewSize();
            var peek = layerName === "behind";
            var x = rect.left;
            var y = rect.top - height * 0.78;

            if (anchor === "tr") {
                x = rect.right - size * (peek ? 0.34 : 0.5);
                y = rect.top - height * (peek ? 0.38 : 0.74);
            } else if (anchor === "tl") {
                x = rect.left - size * (peek ? 0.66 : 0.5);
                y = rect.top - height * (peek ? 0.38 : 0.74);
            } else if (anchor === "tc" || anchor === "gap") {
                x = rect.left + rect.width / 2 - size / 2;
                y = rect.top - height * 0.84;
            } else if (anchor === "outer-right") {
                x = rect.right - size * 0.18;
                y = rect.top - height * 0.8;
            } else if (anchor === "outer-left") {
                x = rect.left - size * 0.82;
                y = rect.top - height * 0.8;
            }

            if (rect.top > view.h - 56) {
                y = view.h - height - 52;
            } else if (rect.bottom < headerH + 24) {
                y = headerH + 10;
            }

            if (view.w < 768) {
                var side = (anchor === "tl" || anchor === "outer-left") ? "left" : "right";
                x = side === "left" ? 8 : view.w - size - 8;
                y = Math.min(rect.top - height * 0.62, view.h - height - 48);
                layerName = "front";
            }

            return {
                x: x,
                y: y,
                pose: poseName || "is-perch",
                layer: layerName || "front",
                side: x + size / 2 < view.w / 2 ? "left" : "right"
            };
        }

        function sectionWaypoints(section) {
            var phone = viewSize().w < 768;
            var points = [];
            var cards;
            var first;
            var last;
            var mid;

            if (section.id === "site-hero") {
                first = rectOf(".laptop") || section.getBoundingClientRect();
                points = [
                    perch(first, "tr", "front", "is-sit"),
                    perch(first, "tl", "front", "is-dance")
                ];
            } else if (section.id === "trusted-results") {
                cards = section.querySelectorAll(".metric-card");
                points = [
                    perch(cards[0].getBoundingClientRect(), "tl", "front", "is-perch"),
                    perch(cards[cards.length - 1].getBoundingClientRect(), "tr", "behind", "is-sit")
                ];
                if (!phone && cardsAreSideBySide(cards[0], cards[1])) {
                    points.splice(1, 0, perch(gapRect(cards[0], cards[1]), "gap", "front", "is-dance"));
                }
            } else if (section.id === "keep-quickbooks") {
                first = rectOf(".qb-keep__visual", section) || section.getBoundingClientRect();
                last = rectOf(".qb-keep__panel", section) || first;
                points = [
                    perch(first, "tr", "front", "is-sit"),
                    perch(last, "outer-left", "behind", "is-perch")
                ];
            } else if (section.id === "powerful-features") {
                cards = section.querySelectorAll(".feature-card");
                points = [
                    perch(cards[0].getBoundingClientRect(), "tl", "front", "is-perch"),
                    perch(cards[cards.length - 1].getBoundingClientRect(), "tr", "front", "is-sit")
                ];
                if (!phone && cardsAreSideBySide(cards[0], cards[1])) {
                    points.splice(1, 0, perch(gapRect(cards[0], cards[1]), "gap", "behind", "is-dance"));
                }
            } else if (section.id === "human-in-the-loop") {
                cards = section.querySelectorAll(".hitl-card");
                points = [
                    perch(cards[0].getBoundingClientRect(), "tl", "front", "is-perch"),
                    perch(cards[cards.length - 1].getBoundingClientRect(), "tr", "behind", "is-sit")
                ];
                if (!phone && cardsAreSideBySide(cards[1], cards[2])) {
                    points.splice(1, 0, perch(gapRect(cards[1], cards[2]), "gap", "front", "is-dance"));
                }
            } else if (section.id === "reconciliation-doc-ai") {
                cards = section.querySelectorAll(".recon-card");
                points = [
                    perch(cards[0].getBoundingClientRect(), "tl", "front", "is-sit"),
                    perch(cards[cards.length - 1].getBoundingClientRect(), "tr", "front", "is-perch")
                ];
                if (!phone && cardsAreSideBySide(cards[0], cards[1])) {
                    points.splice(1, 0, perch(gapRect(cards[0], cards[1]), "gap", "behind", "is-dance"));
                }
            } else if (section.id === "security") {
                cards = section.querySelectorAll(".security-card");
                points = [
                    perch(cards[0].getBoundingClientRect(), "tl", "front", "is-perch"),
                    perch(cards[cards.length - 1].getBoundingClientRect(), "tr", "behind", "is-sit")
                ];
                if (!phone && cardsAreSideBySide(cards[1], cards[2])) {
                    points.splice(1, 0, perch(gapRect(cards[1], cards[2]), "gap", "behind", "is-dance"));
                }
            } else if (section.id === "faqs") {
                first = rectOf(".faq-consult__faqs", section) || section.getBoundingClientRect();
                last = rectOf(".consult-card", section) || first;
                var headerH = header ? header.offsetHeight : 76;
                var height = (genie.offsetHeight || genieSize() * 1.25);
                var formPoint = perch(last, "outer-right", "front", "is-perch");
                if (last.top - height * 0.72 < headerH + 8) {
                    formPoint = {
                        x: Math.min(last.right - 22, viewSize().w - (genie.offsetWidth || genieSize()) - 6),
                        y: headerH + 10,
                        pose: "is-perch",
                        layer: "front",
                        side: "right"
                    };
                } else {
                    formPoint.y = last.top - height * 0.82;
                    formPoint.x = last.right - (genie.offsetWidth || genieSize()) * 0.72;
                }
                points = [
                    perch(first, "tr", "front", "is-sit"),
                    formPoint
                ];
                if (!phone) {
                    points[0].x = first.left;
                    points[0].y = first.top - height * 0.78;
                }
            } else {
                first = section.getBoundingClientRect();
                points = [perch(first, "tr", "front", "is-sit")];
            }

            if (phone && points.length > 2) {
                points = [points[0], points[points.length - 1]];
            }

            return points;
        }

        function getActiveSection() {
            var focusY = window.innerHeight * 0.38;
            var active = sections[0] || null;
            var best = Infinity;

            sections.forEach(function (section) {
                var rect = section.getBoundingClientRect();
                if (rect.bottom < 72 || rect.top > window.innerHeight - 24) {
                    return;
                }

                var distance = Math.abs(rect.top - focusY);
                if (distance < best) {
                    best = distance;
                    active = section;
                }
            });

            return active;
        }

        function sectionProgress(section) {
            var rect = section.getBoundingClientRect();
            if (section.id === "site-hero") {
                return clamp(window.scrollY / Math.max(section.offsetHeight * 0.55, 280), 0, 1);
            }
            var start = window.innerHeight * 0.58;
            var travel = Math.max(rect.height * 0.62, window.innerHeight * 0.48);
            return clamp((start - rect.top) / travel, 0, 1);
        }

        function overlaps(a, b, pad) {
            var gap = pad || 0;
            return a.left < b.right + gap && a.right > b.left - gap && a.top < b.bottom + gap && a.bottom > b.top - gap;
        }

        function avoidProtected(point) {
            var size = genie.offsetWidth || genieSize();
            var height = genie.offsetHeight || size * 1.25;
            var box = {
                left: point.x,
                right: point.x + size,
                top: point.y,
                bottom: point.y + height
            };
            var protectedEls = document.querySelectorAll("main h1, main h2, main h3, main p, .hero__lead, .hero__ctas, .btn, .faq-item, .faq-item button, .consult-form, .consult-card__header, .consult-submit, .consult-form input, .consult-form textarea, .check-list");
            var headerH = header ? header.offsetHeight : 76;
            var view = viewSize();

            protectedEls.forEach(function (el) {
                var rect = el.getBoundingClientRect();
                if (rect.bottom < 0 || rect.top > view.h || !overlaps(box, rect, 6)) {
                    return;
                }

                var leftX = rect.left - size - 8;
                var rightX = rect.right + 8;
                var upY = rect.top - height - 8;
                var canLeft = leftX >= 6;
                var canRight = rightX + size <= view.w - 6;
                var canUp = upY >= headerH + 6;

                if (view.w < 768) {
                    point.x = point.x + size / 2 < view.w / 2 ? 8 : view.w - size - 8;
                    if (canUp) {
                        point.y = upY;
                    } else {
                        point.y = Math.min(view.h - height - 48, rect.bottom + 8);
                    }
                } else if (canRight && (!canLeft || point.x + size / 2 >= view.w / 2 || rect.right > view.w * 0.62)) {
                    point.x = rightX;
                } else if (!canRight && rect.right > view.w * 0.55) {
                    point.x = view.w - size - 6;
                    if (point.x < rect.right - 18 && canUp) {
                        point.y = upY;
                    }
                } else if (canLeft) {
                    point.x = leftX;
                } else if (canUp) {
                    point.y = upY;
                } else if (canRight) {
                    point.x = rightX;
                } else {
                    point.x = clamp(point.x, 6, view.w - size - 6);
                    point.y = canUp ? upY : headerH + 6;
                }

                box.left = point.x;
                box.right = point.x + size;
                box.top = point.y;
                box.bottom = point.y + height;

                if (overlaps(box, rect, 6) && canUp) {
                    point.y = upY;
                    box.top = point.y;
                    box.bottom = point.y + height;
                }
            });

            return point;
        }

        function clampPoint(point) {
            var size = genie.offsetWidth || genieSize();
            var height = genie.offsetHeight || size * 1.25;
            var headerH = header ? header.offsetHeight : 76;
            var note = document.querySelector(".wireframe-note");
            var noteH = note ? note.offsetHeight : 36;
            var view = viewSize();

            point = avoidProtected(clonePoint(point));
            point.x = clamp(point.x, 6, view.w - size - 6);
            point.y = clamp(point.y, headerH + 6, view.h - height - noteH - 8);
            point = avoidProtected(point);
            point.x = clamp(point.x, 6, view.w - size - 6);
            point.y = clamp(point.y, headerH + 6, view.h - height - noteH - 8);
            if (view.w < 768) {
                point.x = point.x + size / 2 < view.w / 2 ? 8 : view.w - size - 8;
            }
            return point;
        }

        function samplePath(points, progress) {
            if (!points.length) {
                return { x: 12, y: 90, pose: "is-sit", layer: "front", side: "right" };
            }

            if (points.length === 1 || progress <= 0) {
                return clampPoint(clonePoint(points[0]));
            }

            if (progress >= 1) {
                return clampPoint(clonePoint(points[points.length - 1]));
            }

            var scaled = progress * (points.length - 1);
            var index = Math.floor(scaled);
            var local = scaled - index;
            var from = points[index];
            var to = points[Math.min(index + 1, points.length - 1)];
            var arc = Math.sin(local * Math.PI) * 26;
            var moving = local > 0.12 && local < 0.88;

            return clampPoint({
                x: lerp(from.x, to.x, local),
                y: lerp(from.y, to.y, local) - arc,
                pose: moving ? (local > 0.35 && local < 0.65 ? "is-dance" : "is-travel") : (local < 0.5 ? from.pose : to.pose),
                layer: local < 0.5 ? from.layer : to.layer,
                side: lerp(from.x, to.x, local) + (genie.offsetWidth || 80) / 2 < viewSize().w / 2 ? "left" : "right"
            });
        }

        function measureTarget() {
            var active = getActiveSection();
            var points;
            var sampled;
            var next;
            var nextPoints;
            var blend;

            if (!active) {
                return;
            }

            points = sectionWaypoints(active);
            sampled = samplePath(points, reduceMotion.matches ? 0 : sectionProgress(active));

            next = active.nextElementSibling;
            while (next && !(next.matches && next.matches("section[id]"))) {
                next = next.nextElementSibling;
            }

            if (!reduceMotion.matches && next && next.matches("section[id]")) {
                blend = clamp((window.innerHeight * 0.42 - next.getBoundingClientRect().top) / (window.innerHeight * 0.28), 0, 1);
                if (blend > 0) {
                    nextPoints = sectionWaypoints(next);
                    sampled = {
                        x: lerp(sampled.x, nextPoints[0].x, blend),
                        y: lerp(sampled.y, nextPoints[0].y, blend) - Math.sin(blend * Math.PI) * 30,
                        pose: blend > 0.15 && blend < 0.9 ? "is-travel" : sampled.pose,
                        layer: blend < 0.5 ? sampled.layer : nextPoints[0].layer,
                        side: sampled.side
                    };
                    sampled = clampPoint(sampled);
                }
            }

            targetX = sampled.x;
            targetY = sampled.y;
            pose = sampled.pose;
            layer = sampled.layer;
            facingLeft = sampled.x + (genie.offsetWidth || 80) / 2 < viewSize().w * 0.46;
        }

        function applyPose() {
            poseClasses.forEach(function (name) {
                genie.classList.toggle(name, name === pose);
            });
            genie.classList.toggle("is-behind", layer === "behind");
            genie.classList.toggle("is-flip", facingLeft);
        }

        function render() {
            measureTarget();

            if (reduceMotion.matches) {
                currentX = targetX;
                currentY = targetY;
            } else {
                currentX += (targetX - currentX) * 0.085;
                currentY += (targetY - currentY) * 0.085;
            }

            genie.style.transform = "translate3d(" + currentX.toFixed(2) + "px," + currentY.toFixed(2) + "px,0)";
            applyPose();
            window.requestAnimationFrame(render);
        }

        layoutGenie();
        measureTarget();
        currentX = targetX;
        currentY = targetY;
        genie.style.transform = "translate3d(" + currentX.toFixed(2) + "px," + currentY.toFixed(2) + "px,0)";
        applyPose();
        window.requestAnimationFrame(render);

        window.addEventListener("resize", layoutGenie);
    }

    startWow();
    startCounters();
    startGenieGuide();
})();
