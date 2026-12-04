    <footer class="mt-auto border-t border-rule bg-paper transition-colors duration-200 dark:border-rule-dark dark:bg-obsidian motion-reduce:transition-none">
        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <a href="index.php" class="font-serif text-lg font-medium tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk dark:focus-visible:outline-coral">
                        Muhammad Zul Fitri<span class="text-rust dark:text-coral">.</span>
                    </a>
                    <p class="mt-1.5 font-mono text-xs text-ink-muted dark:text-chalk-muted">
                        &copy; <?= e(date('Y')) ?> &middot; Bandar Saujana Putra, Selangor &middot; Software &amp; Documentary
                    </p>
                </div>

                <nav aria-label="Footer Navigation" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink-soft dark:text-chalk-soft print:hidden">
                    <a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a>
                    <a href="projects.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Projects</a>
                    <a href="experience.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Experience</a>
                    <a href="education.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Education</a>
                    <a href="photography.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Photography</a>
                    <a href="volunteer.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Volunteer</a>
                    <a href="https://www.linkedin.com/in/mhdzulfitri" target="_blank" rel="noopener noreferrer" class="underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                        LinkedIn &nearr;<span class="sr-only"> (opens in a new tab)</span>
                    </a>
                </nav>
            </div>
        </div>
    </footer>

    <!-- Accessible Darkroom Lightbox Modal -->
    <div
        id="showcase-lightbox"
        role="dialog"
        aria-modal="true"
        aria-labelledby="lightbox-title"
        class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#0c0c0a]/92 p-4 backdrop-blur-xs">
        <div class="relative w-full max-w-5xl overflow-hidden border border-rule-dark bg-obsidian-raised text-chalk shadow-2xl">
            <div class="flex items-center justify-between gap-4 border-b border-rule-dark px-5 py-3.5">
                <div class="min-w-0">
                    <h3 id="lightbox-title" class="truncate font-serif text-lg font-medium text-chalk"></h3>
                    <p id="lightbox-meta" class="truncate font-mono text-[11px] uppercase tracking-wider text-chalk-muted"></p>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <span id="lightbox-counter" class="hidden font-mono text-xs text-chalk-soft"></span>
                    <button
                        id="lightbox-close"
                        type="button"
                        class="inline-flex h-10 w-10 cursor-pointer items-center justify-center border border-rule-dark text-chalk-soft transition-colors hover:border-chalk hover:text-chalk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coral"
                        aria-label="Close image showcase">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="lightbox-stage" class="relative flex min-h-[260px] items-center justify-center bg-[#090908] sm:min-h-[420px]">
                <div
                    id="lightbox-skeleton"
                    aria-hidden="true"
                    class="skeleton-block-dark pointer-events-none absolute inset-0 z-[5] transition-opacity duration-300 motion-reduce:transition-none"></div>

                <button
                    id="lightbox-prev"
                    type="button"
                    class="absolute left-3 z-10 hidden h-11 w-11 cursor-pointer items-center justify-center border border-chalk/25 bg-[#0c0c0a]/80 text-chalk transition-colors hover:border-chalk hover:bg-[#0c0c0a] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coral"
                    aria-label="Previous image">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>

                <img id="lightbox-img" src="" alt="" decoding="async" class="relative z-[6] max-h-[70vh] w-full object-contain opacity-0 transition-opacity duration-300 motion-reduce:transition-none">

                <button
                    id="lightbox-next"
                    type="button"
                    class="absolute right-3 z-10 hidden h-11 w-11 cursor-pointer items-center justify-center border border-chalk/25 bg-[#0c0c0a]/80 text-chalk transition-colors hover:border-chalk hover:bg-[#0c0c0a] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coral"
                    aria-label="Next image">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-rule-dark px-5 py-4">
                <p id="lightbox-caption" class="min-w-0 flex-1 text-sm leading-6 text-chalk-soft"></p>
                <a
                    id="lightbox-link"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden min-h-10 shrink-0 items-center gap-1.5 border border-chalk bg-chalk px-4 py-2 font-mono text-xs font-medium uppercase tracking-wider text-obsidian transition-colors hover:border-coral hover:bg-coral hover:text-chalk focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-coral">
                    <span>Visit Website</span>
                    <span aria-hidden="true">&nearr;</span>
                    <span class="sr-only">(opens in a new tab)</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // Night Mode (Darkroom Theme) controller with localStorage persistence
            const themeButtons = document.querySelectorAll('[data-theme-toggle]');
            const themeStatus = document.getElementById('theme-status');
            const themeColorMeta = document.querySelector('meta[name="theme-color"]');

            function syncThemeUI(isDark, announce) {
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
                if (themeColorMeta) {
                    themeColorMeta.setAttribute('content', isDark ? '#121210' : '#f6f4ef');
                }
                themeButtons.forEach((btn) => {
                    btn.setAttribute('aria-pressed', String(isDark));
                    btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                    btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                });
                if (announce && themeStatus) {
                    themeStatus.textContent = isDark ? 'Dark mode enabled.' : 'Light mode enabled.';
                }
            }

            syncThemeUI(document.documentElement.classList.contains('dark'), false);

            themeButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nextDark = !document.documentElement.classList.contains('dark');
                    syncThemeUI(nextDark, true);
                    try {
                        localStorage.setItem('portfolio-theme', nextDark ? 'dark' : 'light');
                    } catch {}
                });
            });

            // Mobile navigation menu
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClose = document.getElementById('icon-close');

            function setMenuOpen(open) {
                if (!menuBtn || !mobileMenu) return;
                menuBtn.setAttribute('aria-expanded', String(open));
                mobileMenu.classList.toggle('hidden', !open);
                if (iconOpen) iconOpen.classList.toggle('hidden', open);
                if (iconClose) iconClose.classList.toggle('hidden', !open);
            }

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
                    setMenuOpen(!isExpanded);
                });

                document.querySelectorAll('[data-mobile-nav-link]').forEach((link) => {
                    link.addEventListener('click', () => setMenuOpen(false));
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && menuBtn.getAttribute('aria-expanded') === 'true') {
                        setMenuOpen(false);
                        menuBtn.focus();
                    }
                });
            }

            // Print action
            document.querySelectorAll('[data-print-cv]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    setMenuOpen(false);
                    window.print();
                });
            });

            // Reusable accessible filter + optional search controller (editorial tab style)
            document.querySelectorAll('[data-filter-group]').forEach((group) => {
                const groupName = group.getAttribute('data-filter-group');
                const buttons = group.querySelectorAll('[data-filter-value]');
                const items = document.querySelectorAll(`[data-filter-item="${groupName}"]`);
                const searchInput = document.querySelector(`[data-filter-search="${groupName}"]`);
                const statusEl = document.querySelector(`[data-filter-status="${groupName}"]`);
                const emptyEl = document.querySelector(`[data-filter-empty="${groupName}"]`);

                let activeCategory = 'all';

                function applyFilters() {
                    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                    let visibleCount = 0;

                    items.forEach((item) => {
                        const itemCat = item.getAttribute('data-category') || '';
                        const searchHaystack = (item.getAttribute('data-search') || item.textContent || '').toLowerCase();
                        const catMatch = activeCategory === 'all' || itemCat === activeCategory;
                        const textMatch = query === '' || searchHaystack.includes(query);
                        const match = catMatch && textMatch;
                        item.classList.toggle('hidden', !match);
                        if (match) visibleCount++;
                    });

                    if (emptyEl) {
                        emptyEl.classList.toggle('hidden', visibleCount > 0);
                    }

                    if (statusEl) {
                        const label = activeCategory === 'all' ? 'all categories' : activeCategory;
                        const suffix = query ? ` matching "${query}"` : '';
                        statusEl.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'item' : 'items'} in ${label}${suffix}.`;
                    }
                }

                buttons.forEach((button) => {
                    button.addEventListener('click', () => {
                        activeCategory = button.getAttribute('data-filter-value') || 'all';
                        buttons.forEach((btn) => {
                            const active = btn === button;
                            btn.setAttribute('aria-pressed', String(active));
                            btn.classList.toggle('border-rust', active);
                            btn.classList.toggle('text-ink', active);
                            btn.classList.toggle('font-semibold', active);
                            btn.classList.toggle('dark:border-coral', active);
                            btn.classList.toggle('dark:text-chalk', active);
                            btn.classList.toggle('border-transparent', !active);
                            btn.classList.toggle('text-ink-muted', !active);
                            btn.classList.toggle('font-normal', !active);
                            btn.classList.toggle('dark:text-chalk-muted', !active);
                        });
                        applyFilters();
                    });
                });

                if (searchInput) {
                    searchInput.addEventListener('input', applyFilters);
                }
            });

            // Copy email with visible & screen-reader feedback
            const copyEmailBtn = document.getElementById('copy-email-btn');
            const copyEmailStatus = document.getElementById('copy-email-status');
            if (copyEmailBtn) {
                copyEmailBtn.addEventListener('click', async () => {
                    const email = copyEmailBtn.getAttribute('data-copy-email') || '';
                    try {
                        await navigator.clipboard.writeText(email);
                        if (copyEmailStatus) copyEmailStatus.textContent = 'Email copied to clipboard.';
                        const original = copyEmailBtn.textContent;
                        copyEmailBtn.textContent = 'Copied';
                        setTimeout(() => {
                            copyEmailBtn.textContent = original;
                            if (copyEmailStatus) copyEmailStatus.textContent = '';
                        }, 2200);
                    } catch {
                        if (copyEmailStatus) copyEmailStatus.textContent = 'Could not copy automatically. Email: ' + email;
                    }
                });
            }

            // Accessible Multi-Image Showcase Lightbox
            const lightbox = document.getElementById('showcase-lightbox');
            const lightboxStage = document.getElementById('lightbox-stage');
            const lightboxSkeleton = document.getElementById('lightbox-skeleton');
            const lightboxClose = document.getElementById('lightbox-close');
            const lightboxPrev = document.getElementById('lightbox-prev');
            const lightboxNext = document.getElementById('lightbox-next');
            const lightboxCounter = document.getElementById('lightbox-counter');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxTitle = document.getElementById('lightbox-title');
            const lightboxCaption = document.getElementById('lightbox-caption');
            const lightboxMeta = document.getElementById('lightbox-meta');
            const lightboxLink = document.getElementById('lightbox-link');

            let slides = [];
            let currentIndex = 0;
            let lastTrigger = null;
            let lightboxLoadToken = 0;

            function setLightboxLoading(isLoading) {
                if (lightboxStage) {
                    lightboxStage.setAttribute('aria-busy', String(isLoading));
                }
                if (lightboxSkeleton) {
                    lightboxSkeleton.classList.toggle('opacity-100', isLoading);
                    lightboxSkeleton.classList.toggle('opacity-0', !isLoading);
                }
                if (lightboxImg) {
                    lightboxImg.classList.toggle('opacity-0', isLoading);
                    lightboxImg.classList.toggle('opacity-100', !isLoading);
                }
            }

            function renderSlide() {
                if (!slides.length) return;
                const slide = slides[currentIndex];
                if (lightboxImg) {
                    const token = ++lightboxLoadToken;
                    const nextSrc = slide.src || '';
                    setLightboxLoading(true);
                    lightboxImg.alt = slide.alt || '';

                    const finish = () => {
                        if (token !== lightboxLoadToken) return;
                        setLightboxLoading(false);
                    };

                    lightboxImg.onload = () => {
                        if (typeof lightboxImg.decode === 'function') {
                            lightboxImg.decode().catch(() => {}).finally(finish);
                        } else {
                            finish();
                        }
                    };
                    lightboxImg.onerror = finish;
                    lightboxImg.src = nextSrc;

                    if (lightboxImg.complete && lightboxImg.naturalWidth > 0) {
                        if (typeof lightboxImg.decode === 'function') {
                            lightboxImg.decode().catch(() => {}).finally(finish);
                        } else {
                            finish();
                        }
                    }
                }
                if (lightboxCaption) {
                    lightboxCaption.textContent = slide.caption || '';
                }
                const multi = slides.length > 1;
                if (lightboxPrev) {
                    lightboxPrev.classList.toggle('hidden', !multi);
                    lightboxPrev.classList.toggle('inline-flex', multi);
                }
                if (lightboxNext) {
                    lightboxNext.classList.toggle('hidden', !multi);
                    lightboxNext.classList.toggle('inline-flex', multi);
                }
                if (lightboxCounter) {
                    lightboxCounter.classList.toggle('hidden', !multi);
                    const curr = String(currentIndex + 1).padStart(2, '0');
                    const tot = String(slides.length).padStart(2, '0');
                    lightboxCounter.textContent = `${curr} / ${tot}`;
                }
            }

            function closeLightbox() {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                if (lastTrigger && typeof lastTrigger.focus === 'function') {
                    lastTrigger.focus();
                }
            }

            if (lightbox && lightboxClose) {
                document.querySelectorAll('[data-gallery-trigger]').forEach((trigger) => {
                    trigger.addEventListener('click', () => {
                        try {
                            const parsed = JSON.parse(trigger.getAttribute('data-gallery') || '[]');
                            if (!Array.isArray(parsed) || parsed.length === 0) return;
                            slides = parsed;
                        } catch {
                            return;
                        }

                        lastTrigger = trigger;
                        const requestedIndex = parseInt(trigger.getAttribute('data-gallery-index') || '0', 10);
                        currentIndex = Number.isNaN(requestedIndex) ? 0 : Math.max(0, Math.min(requestedIndex, slides.length - 1));

                        if (lightboxTitle) lightboxTitle.textContent = trigger.getAttribute('data-gallery-title') || '';
                        if (lightboxMeta) lightboxMeta.textContent = trigger.getAttribute('data-gallery-meta') || '';
                        if (lightboxLink) {
                            const rawUrl = (trigger.getAttribute('data-gallery-url') || '').trim();
                            const isSafeHttp = rawUrl.startsWith('https://') || rawUrl.startsWith('http://');
                            if (isSafeHttp) {
                                lightboxLink.setAttribute('href', rawUrl);
                                lightboxLink.classList.remove('hidden');
                                lightboxLink.classList.add('inline-flex');
                            } else {
                                lightboxLink.setAttribute('href', '#');
                                lightboxLink.classList.add('hidden');
                                lightboxLink.classList.remove('inline-flex');
                            }
                        }

                        renderSlide();
                        lightbox.classList.remove('hidden');
                        lightbox.classList.add('flex');
                        document.body.classList.add('overflow-hidden');
                        lightboxClose.focus();
                    });
                });

                if (lightboxPrev) {
                    lightboxPrev.addEventListener('click', () => {
                        if (slides.length < 2) return;
                        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                        renderSlide();
                    });
                }

                if (lightboxNext) {
                    lightboxNext.addEventListener('click', () => {
                        if (slides.length < 2) return;
                        currentIndex = (currentIndex + 1) % slides.length;
                        renderSlide();
                    });
                }

                lightboxClose.addEventListener('click', closeLightbox);
                lightbox.addEventListener('click', (event) => {
                    if (event.target === lightbox) closeLightbox();
                });
                document.addEventListener('keydown', (event) => {
                    if (lightbox.classList.contains('hidden')) return;
                    if (event.key === 'Escape') {
                        closeLightbox();
                    } else if (event.key === 'ArrowLeft' && slides.length > 1) {
                        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                        renderSlide();
                    } else if (event.key === 'ArrowRight' && slides.length > 1) {
                        currentIndex = (currentIndex + 1) % slides.length;
                        renderSlide();
                    }
                });
            }

            // Progressive Lazy-Loading & Skeleton Reveal Controller
            const prefersReducedMotion = Boolean(
                window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
            );

            function markImageReady(img) {
                if (!img || img.getAttribute('data-img-ready') === 'true') return;
                img.setAttribute('data-img-ready', 'true');
                const wrap = img.closest('.lazy-media-wrap');
                if (wrap) {
                    wrap.setAttribute('data-img-loaded', 'true');
                    const skeleton = wrap.querySelector('.lazy-media-skeleton');
                    if (skeleton) {
                        window.setTimeout(() => {
                            skeleton.style.display = 'none';
                        }, prefersReducedMotion ? 0 : 320);
                    }
                }
            }

            function bindLazyImage(img) {
                if (!img) return;
                const finish = () => {
                    if (typeof img.decode === 'function' && img.naturalWidth > 0) {
                        img.decode().catch(() => {}).finally(() => markImageReady(img));
                    } else {
                        markImageReady(img);
                    }
                };

                if (img.complete && img.naturalWidth > 0) {
                    finish();
                    return;
                }

                img.addEventListener('load', finish, { once: true });
                img.addEventListener('error', () => markImageReady(img), { once: true });
            }

            document.querySelectorAll('img[data-lazy-img]').forEach(bindLazyImage);

            const lazyCards = Array.from(document.querySelectorAll('[data-lazy-card]'));

            function waitForPrimaryImage(card, maxWaitMs) {
                const primaryImg = card.querySelector('img[data-lazy-img]');
                if (!primaryImg || (primaryImg.complete && primaryImg.naturalWidth > 0)) {
                    return Promise.resolve();
                }

                return new Promise((resolve) => {
                    let settled = false;
                    const done = () => {
                        if (settled) return;
                        settled = true;
                        resolve();
                    };

                    primaryImg.addEventListener('load', done, { once: true });
                    primaryImg.addEventListener('error', done, { once: true });
                    window.setTimeout(done, maxWaitMs);
                });
            }

            function revealLazyCard(card, staggerMs) {
                if (!card || card.dataset.lazyRevealing === 'true' || card.getAttribute('data-lazy-loaded') === 'true') {
                    return;
                }
                card.dataset.lazyRevealing = 'true';

                const minSkeletonMs = prefersReducedMotion ? 0 : 200 + staggerMs;
                const delayPromise = minSkeletonMs > 0
                    ? new Promise((resolve) => window.setTimeout(resolve, minSkeletonMs))
                    : Promise.resolve();

                Promise.all([waitForPrimaryImage(card, 1200), delayPromise]).then(() => {
                    card.setAttribute('data-lazy-loaded', 'true');
                    card.setAttribute('aria-busy', 'false');
                    const skeleton = card.querySelector(':scope > [data-lazy-skeleton]');
                    if (skeleton) {
                        window.setTimeout(() => {
                            skeleton.style.display = 'none';
                        }, prefersReducedMotion ? 0 : 320);
                    }
                });
            }

            if (lazyCards.length > 0) {
                lazyCards.forEach((card) => {
                    card.setAttribute('aria-busy', 'true');
                });

                if ('IntersectionObserver' in window) {
                    const cardObserver = new IntersectionObserver(
                        (entries) => {
                            let batchIndex = 0;
                            entries.forEach((entry) => {
                                if (!entry.isIntersecting) return;
                                const card = entry.target;
                                cardObserver.unobserve(card);
                                const stagger = Math.min(batchIndex * 55, 220);
                                batchIndex++;
                                revealLazyCard(card, stagger);
                            });
                        },
                        { rootMargin: '60px 0px', threshold: 0.05 }
                    );

                    lazyCards.forEach((card) => cardObserver.observe(card));

                    // Keyboard safety net: immediately reveal a card if focus moves inside it
                    document.addEventListener('focusin', (event) => {
                        const target = event.target;
                        if (!(target instanceof Element)) return;
                        const card = target.closest('[data-lazy-card]:not([data-lazy-loaded="true"])');
                        if (card) {
                            cardObserver.unobserve(card);
                            revealLazyCard(card, 0);
                        }
                    });
                } else {
                    lazyCards.forEach((card) => revealLazyCard(card, 0));
                }
            }
        })();
    </script>
</body>

</html>
