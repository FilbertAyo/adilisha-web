/* =========================================================================
 * Adilisha Agenda 2049 – Flipbook Viewer
 * -------------------------------------------------------------------------
 * Renders a PDF as a realistic, page-turning book using:
 *   - PDF.js     -> rasterises PDF pages to <canvas> (on demand)
 *   - StPageFlip -> realistic drag/click page-turn, single & double page
 *
 * Design goals: progressive (lazy) page rendering, responsive single/double
 * page modes, zoom, fullscreen, thumbnails, keyboard + ARIA accessibility,
 * and graceful degradation to a download link if the libraries fail to load.
 * ========================================================================= */
(function () {
    'use strict';

    var root = document.getElementById('agenda-flipbook');
    if (!root) {
        return;
    }

    var PDF_URL = root.dataset.pdfUrl;
    var DOWNLOAD_URL = root.dataset.downloadUrl || PDF_URL;
    var WORKER_URL = root.dataset.workerUrl;

    // --- DOM references ---------------------------------------------------
    var bookEl = document.getElementById('agenda-book');
    var zoomEl = root.querySelector('.agenda-flipbook__zoom');
    var bookArea = root.querySelector('.agenda-flipbook__book-area');
    var thumbsEl = root.querySelector('.agenda-flipbook__thumbs');
    var statusEl = root.querySelector('.agenda-flipbook__status');
    var progressEl = root.querySelector('.agenda-flipbook__progress');
    var stageEl = root.querySelector('.agenda-flipbook__stage');

    var btnPrev = root.querySelector('[data-action="prev"]');
    var btnNext = root.querySelector('[data-action="next"]');
    var btnZoomIn = root.querySelector('[data-action="zoom-in"]');
    var btnZoomOut = root.querySelector('[data-action="zoom-out"]');
    var btnFullscreen = root.querySelector('[data-action="fullscreen"]');
    var pageInput = root.querySelector('.agenda-flipbook__page-input');
    var pageTotalEl = root.querySelector('.agenda-flipbook__page-total');

    // --- State ------------------------------------------------------------
    var pdfDoc = null;
    var pageFlip = null;
    var totalPages = 0;
    var pageElements = []; // .page divs handed to StPageFlip
    var renderedPages = {}; // 1-based -> true
    var renderingPages = {}; // 1-based -> Promise (de-dupe)
    var thumbsRendered = {};
    var pageRatio = 1.4; // page height / width (set from the first page)
    var isLandscape = false; // landscape docs are shown one large page at a time
    var resizeTimer = null;
    var zoom = 1;
    var ZOOM_MIN = 1;
    var ZOOM_MAX = 2.5;
    var ZOOM_STEP = 0.25;
    var RENDER_WINDOW = 2; // pages to pre-render on each side of current

    // Guard: required libraries present?
    if (typeof window.pdfjsLib === 'undefined' || typeof window.St === 'undefined') {
        showError('The viewer could not be loaded.');
        return;
    }

    pdfjsLib.GlobalWorkerOptions.workerSrc = WORKER_URL;

    // =====================================================================
    // Bootstrapping
    // =====================================================================
    function init() {
        var loadingTask = pdfjsLib.getDocument({
            url: PDF_URL,
            // Progressive fetching keeps large docs snappy.
            rangeChunkSize: 65536,
            disableAutoFetch: true,
            disableStream: false,
        });

        loadingTask.onProgress = function (data) {
            if (data && data.total && progressEl) {
                var pct = Math.min(100, Math.round((data.loaded / data.total) * 100));
                progressEl.textContent = 'Loading document… ' + pct + '%';
            }
        };

        loadingTask.promise
            .then(function (pdf) {
                pdfDoc = pdf;
                totalPages = pdf.numPages;
                return pdf.getPage(1);
            })
            .then(function (firstPage) {
                buildBook(firstPage);
            })
            .catch(function (err) {
                console.error('Agenda flipbook failed to load PDF:', err);
                showError('We were unable to open the document right now.');
            });
    }

    // =====================================================================
    // Build book & StPageFlip
    // =====================================================================
    function buildBook(firstPage) {
        var vp = firstPage.getViewport({ scale: 1 });
        pageRatio = vp.height / vp.width; // height-to-width

        // Landscape/presentation-style pages look cramped in a two-page spread,
        // so we present one large page at a time for them. Portrait documents
        // keep the classic open-book (double-page) spread on wide screens.
        isLandscape = vp.width > vp.height;

        statusEl.style.display = 'none';
        stageEl.style.display = 'flex';

        createPageShells();
        createPageFlip(0);
        buildThumbnails();
        syncPageIndicator(0);
        updateNavButtons();
        bindControls();

        // Landscape docs use a fixed pixel size (the only reliable way to keep
        // a single, large page at every width), so we rebuild on resize.
        window.addEventListener('resize', onWindowResize);
    }

    // Build the empty .page shells handed to StPageFlip (canvases render lazily).
    function createPageShells() {
        bookEl.innerHTML = '';
        pageElements = [];
        renderedPages = {};
        renderingPages = {};

        for (var i = 1; i <= totalPages; i++) {
            var page = document.createElement('div');
            page.className = 'page';
            page.setAttribute('data-page', String(i));
            if (i === 1 || i === totalPages) {
                page.setAttribute('data-density', 'hard');
            }
            var loader = document.createElement('div');
            loader.className = 'page__loader';
            page.appendChild(loader);
            bookEl.appendChild(page);
            pageElements.push(page);
        }
    }

    // Compute the StPageFlip options for the current viewport.
    function computeSettings() {
        if (isLandscape) {
            // Fixed size = guaranteed single page that fills the container width
            // (capped) without the minWidth "floor" issue of stretch mode.
            // Leave ~8% headroom: StPageFlip adds a flip-shadow margin around
            // the page, and this keeps it from overflowing the container.
            var avail = (bookArea.clientWidth || root.clientWidth || 800) * 0.92;
            var width = Math.max(280, Math.min(avail, 1000));
            var maxByHeight = Math.round((window.innerHeight * 0.85) / pageRatio);
            width = Math.min(width, maxByHeight);
            var height = Math.round(width * pageRatio);

            return {
                width: width,
                height: height,
                size: 'fixed',
                maxShadowOpacity: 0.5,
                showCover: false,
                usePortrait: true,
                mobileScrollSupport: false,
                flippingTime: 700,
                drawShadow: true,
            };
        }

        // Portrait documents: responsive open-book spread.
        var baseWidth = 440;
        return {
            width: baseWidth,
            height: Math.round(baseWidth * pageRatio),
            size: 'stretch',
            minWidth: 280,
            maxWidth: 820,
            minHeight: Math.round(280 * pageRatio),
            maxHeight: Math.round(820 * pageRatio),
            maxShadowOpacity: 0.5,
            showCover: true,
            usePortrait: true,
            mobileScrollSupport: false,
            flippingTime: 700,
            drawShadow: true,
        };
    }

    function createPageFlip(targetIndex) {
        pageFlip = new St.PageFlip(bookEl, computeSettings());
        pageFlip.loadFromHTML(pageElements);
        pageFlip.on('flip', onFlip);
        pageFlip.on('changeState', updateNavButtons);

        if (targetIndex > 0) {
            pageFlip.turnToPage(targetIndex);
        }
        ensureWindowRendered(pageFlip.getCurrentPageIndex());
    }

    function onWindowResize() {
        if (!isLandscape) {
            return; // stretch mode handles portrait responsively on its own
        }
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (!pageFlip) {
                return;
            }
            var current = pageFlip.getCurrentPageIndex();
            pageFlip.destroy();
            createPageShells();
            createPageFlip(current);
            syncPageIndicator(pageFlip.getCurrentPageIndex());
            updateNavButtons();
        }, 250);
    }

    // =====================================================================
    // Lazy page rendering
    // =====================================================================
    function renderPage(pageNumber) {
        if (renderedPages[pageNumber]) {
            return Promise.resolve();
        }
        if (renderingPages[pageNumber]) {
            return renderingPages[pageNumber];
        }

        var el = pageElements[pageNumber - 1];
        if (!el) {
            return Promise.resolve();
        }

        var task = pdfDoc.getPage(pageNumber).then(function (page) {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var targetCssWidth = 900; // crisp at max book size
            var base = page.getViewport({ scale: 1 });
            var scale = (targetCssWidth / base.width) * dpr;
            var viewport = page.getViewport({ scale: scale });

            var canvas = document.createElement('canvas');
            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);
            var ctx = canvas.getContext('2d', { alpha: false });

            return page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                var loader = el.querySelector('.page__loader');
                if (loader) {
                    loader.remove();
                }
                el.appendChild(canvas);
                renderedPages[pageNumber] = true;
                delete renderingPages[pageNumber];
            });
        }).catch(function (err) {
            console.error('Failed to render page ' + pageNumber, err);
            delete renderingPages[pageNumber];
        });

        renderingPages[pageNumber] = task;
        return task;
    }

    // Render the spread around a given page index (0-based StPageFlip index).
    function ensureWindowRendered(pageIndex) {
        var center = pageIndex + 1; // to 1-based
        var from = Math.max(1, center - RENDER_WINDOW);
        var to = Math.min(totalPages, center + RENDER_WINDOW + 1);
        for (var p = from; p <= to; p++) {
            renderPage(p);
        }
    }

    // =====================================================================
    // Thumbnails
    // =====================================================================
    function buildThumbnails() {
        if (!thumbsEl) {
            return;
        }
        for (var i = 1; i <= totalPages; i++) {
            (function (pageNumber) {
                var thumb = document.createElement('button');
                thumb.type = 'button';
                thumb.className = 'agenda-flipbook__thumb';
                thumb.setAttribute('data-page', String(pageNumber));
                thumb.setAttribute('aria-label', 'Go to page ' + pageNumber);

                var num = document.createElement('span');
                num.className = 'agenda-flipbook__thumb-num';
                num.textContent = pageNumber;
                thumb.appendChild(num);

                thumb.addEventListener('click', function () {
                    goToPage(pageNumber);
                });

                thumbsEl.appendChild(thumb);
            })(i);
        }

        // Render thumbnail images lazily as they scroll into view.
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        renderThumbnail(parseInt(entry.target.getAttribute('data-page'), 10), entry.target);
                        io.unobserve(entry.target);
                    }
                });
            }, { root: thumbsEl, rootMargin: '200px' });

            thumbsEl.querySelectorAll('.agenda-flipbook__thumb').forEach(function (t) {
                io.observe(t);
            });
        } else {
            thumbsEl.querySelectorAll('.agenda-flipbook__thumb').forEach(function (t) {
                renderThumbnail(parseInt(t.getAttribute('data-page'), 10), t);
            });
        }

        highlightThumb(1);
    }

    function renderThumbnail(pageNumber, container) {
        if (thumbsRendered[pageNumber] || !pdfDoc) {
            return;
        }
        thumbsRendered[pageNumber] = true;

        pdfDoc.getPage(pageNumber).then(function (page) {
            var base = page.getViewport({ scale: 1 });
            var scale = 130 / base.width;
            var viewport = page.getViewport({ scale: scale });

            var canvas = document.createElement('canvas');
            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);
            var ctx = canvas.getContext('2d', { alpha: false });

            page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                container.insertBefore(canvas, container.firstChild);
            });
        }).catch(function () {
            thumbsRendered[pageNumber] = false;
        });
    }

    function highlightThumb(pageNumber) {
        if (!thumbsEl) {
            return;
        }
        thumbsEl.querySelectorAll('.agenda-flipbook__thumb').forEach(function (t) {
            t.classList.remove('is-active');
        });
        var active = thumbsEl.querySelector('.agenda-flipbook__thumb[data-page="' + pageNumber + '"]');
        if (active) {
            active.classList.add('is-active');
            active.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    }

    // =====================================================================
    // Navigation & indicators
    // =====================================================================
    function onFlip(e) {
        var index = e.data; // 0-based
        ensureWindowRendered(index);
        syncPageIndicator(index);
        updateNavButtons();
    }

    function syncPageIndicator(pageIndex) {
        var human = pageIndex + 1;
        if (pageInput) {
            pageInput.value = human;
        }
        highlightThumb(human);
    }

    function updateNavButtons() {
        if (!pageFlip) {
            return;
        }
        var idx = pageFlip.getCurrentPageIndex();
        if (btnPrev) {
            btnPrev.disabled = idx <= 0;
        }
        if (btnNext) {
            btnNext.disabled = idx >= totalPages - 1;
        }
    }

    function goToPage(pageNumber) {
        if (!pageFlip) {
            return;
        }
        var clamped = Math.max(1, Math.min(totalPages, pageNumber));
        ensureWindowRendered(clamped - 1);
        pageFlip.flip(clamped - 1);
    }

    // =====================================================================
    // Zoom
    // =====================================================================
    function applyZoom() {
        zoomEl.style.transform = 'scale(' + zoom + ')';
        bookArea.style.overflow = zoom > 1 ? 'auto' : 'hidden';
        if (btnZoomIn) {
            btnZoomIn.disabled = zoom >= ZOOM_MAX;
        }
        if (btnZoomOut) {
            btnZoomOut.disabled = zoom <= ZOOM_MIN;
        }
    }

    function zoomIn() {
        zoom = Math.min(ZOOM_MAX, +(zoom + ZOOM_STEP).toFixed(2));
        applyZoom();
    }

    function zoomOut() {
        zoom = Math.max(ZOOM_MIN, +(zoom - ZOOM_STEP).toFixed(2));
        applyZoom();
    }

    // =====================================================================
    // Fullscreen
    // =====================================================================
    function toggleFullscreen() {
        var fsEl = document.fullscreenElement || document.webkitFullscreenElement;
        if (!fsEl) {
            if (root.requestFullscreen) {
                root.requestFullscreen();
            } else if (root.webkitRequestFullscreen) {
                root.webkitRequestFullscreen();
            }
        } else if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
    }

    function onFullscreenChange() {
        // Let StPageFlip recompute its stretch dimensions for the new viewport.
        setTimeout(function () {
            window.dispatchEvent(new Event('resize'));
        }, 120);
    }

    // =====================================================================
    // Controls binding
    // =====================================================================
    function bindControls() {
        if (btnPrev) {
            btnPrev.addEventListener('click', function () { pageFlip.flipPrev(); });
        }
        if (btnNext) {
            btnNext.addEventListener('click', function () { pageFlip.flipNext(); });
        }
        if (btnZoomIn) {
            btnZoomIn.addEventListener('click', zoomIn);
        }
        if (btnZoomOut) {
            btnZoomOut.addEventListener('click', zoomOut);
        }
        if (btnFullscreen) {
            btnFullscreen.addEventListener('click', toggleFullscreen);
        }
        if (pageInput) {
            pageInput.addEventListener('change', function () {
                goToPage(parseInt(pageInput.value, 10) || 1);
            });
        }

        document.addEventListener('fullscreenchange', onFullscreenChange);
        document.addEventListener('webkitfullscreenchange', onFullscreenChange);

        // Keyboard navigation when the viewer (or a child) is focused.
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                pageFlip.flipPrev();
                e.preventDefault();
            } else if (e.key === 'ArrowRight') {
                pageFlip.flipNext();
                e.preventDefault();
            }
        });

        applyZoom();
    }

    // =====================================================================
    // Error / fallback
    // =====================================================================
    function showError(message) {
        if (!statusEl) {
            return;
        }
        statusEl.className = 'agenda-flipbook__status agenda-flipbook__status--error';
        statusEl.innerHTML =
            '<p>' + message + '</p>' +
            '<a href="' + DOWNLOAD_URL + '" target="_blank" rel="noopener">Open the document instead</a>';
        statusEl.style.display = 'flex';
        if (stageEl) {
            stageEl.style.display = 'none';
        }
    }

    // Kick things off.
    init();

    // Update the page-count UI once the document is loaded. (These elements are
    // optional, so the interval always clears itself when the count is known.)
    var totalSync = setInterval(function () {
        if (totalPages > 0) {
            if (pageTotalEl) {
                pageTotalEl.textContent = totalPages;
            }
            if (pageInput) {
                pageInput.setAttribute('max', String(totalPages));
            }
            clearInterval(totalSync);
        }
    }, 100);
})();
