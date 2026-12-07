<?php
/**
 * QGMS - Quality Giving Management System
 * Run by QGM Inc. - System Provider for Non-Profit Aid Logistics & IK Campaigns
 * Common Footer Template
 */
?>
    <!-- Main Footer -->
    <footer class="main-footer over-layer-black" style="background: #0f172a; color: #94a3b8; padding: 70px 0 30px;">
        <div class="container">
            <div class="row">
                <!-- Column 1: About Us -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="footer-about-col">
                        <h4 style="color: #fff; font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">About QGMS</h4>
                        <p style="font-size: 13.5px; line-height: 1.7; color: #94a3b8;">
                        Inspiring Kindness is operated by QGM Inc. as the enterprise system provider powering non-profit aid logistics and the Inspiring Kindness campaign run by dedicated non-profit organizations.
                        </p>
                        <div class="social text-left mt-3">
                            <a href="<?= LINK_FACEBOOK ?>" target="_blank" rel="noopener" class="text-white mr-3"><i class="fa fa-facebook"></i></a>
                            <a href="<?= LINK_TWITTER ?>" target="_blank" rel="noopener" class="text-white mr-3"><i class="fa fa-twitter"></i></a>
                            <a href="<?= LINK_LINKEDIN ?>" target="_blank" rel="noopener" class="text-white mr-3"><i class="fa fa-linkedin"></i></a>
                            <a href="<?= LINK_YOUTUBE ?>" target="_blank" rel="noopener" class="text-white"><i class="fa fa-youtube-play"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Quick Links / Tags -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="footer-tags-col">
                        <h4 style="color: #fff; font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">Quick Links</h4>
                        <ul class="list-unstyled" style="font-size: 14px; line-height: 2.2;">
                            <li><a href="index.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Home</a></li>
                            <li><a href="aid-logistics.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Aid Logistics</a></li>
                            <li><a href="about.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> IK Campaign</a></li>
                            <li><a href="why-us.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Why Kindness Matters</a></li>
                            <li><a href="team.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Leadership Team</a></li>
                            <li><a href="wishes.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Child Wishes Gallery</a></li>
                            <li><a href="contact.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Contact Us</a></li>
                            <li><a href="privacy-policy.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Privacy Policy</a></li>
                            <li><a href="terms.php" style="color: #94a3b8; text-decoration: none;"><i class="fa fa-angle-right mr-2 text-danger"></i> Terms & Conditions</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Column 3: Newsletter & Contact -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="footer-newsletter-col">
                        <h4 style="color: #fff; font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">Newsletter</h4>
                        <p style="font-size: 13.5px; color: #94a3b8;">Subscribe to receive inspiring kindness updates and stories.</p>
                        
                        <form id="newsletter-form" class="mt-3">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::getCsrfToken()) ?>">
                            <div class="input-group mb-2">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required style="border-radius: 4px 0 0 4px; border: none; font-size: 13px;">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit" style="background: var(--primary-brand); border-color: var(--primary-brand); font-size: 13px; font-weight: 700; text-transform: uppercase;">Subscribe</button>
                                </div>
                            </div>
                            <div id="newsletter-msg" style="font-size: 12px; display: none;"></div>
                        </form>
                    </div>
                </div>

                <!-- Column 4: Contact & App Badges -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                    <div class="footer-contact-col">
                        <h4 style="color: #fff; font-size: 18px; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">Get In Touch</h4>
                        <p style="font-size: 13.5px; color: #94a3b8; margin-bottom: 8px;">
                            <i class="fa fa-phone mr-2" style="color: var(--primary-brand);"></i> <?= SITE_PHONE ?>
                        </p>
                        <p style="font-size: 13.5px; color: #94a3b8; margin-bottom: 8px;">
                            <i class="fa fa-envelope mr-2" style="color: var(--primary-brand);"></i> <?= SITE_EMAIL ?>
                        </p>
                        <p style="font-size: 13.5px; color: #94a3b8; margin-bottom: 20px;">
                            <i class="fa fa-map-marker mr-2" style="color: var(--primary-brand);"></i> <?= SITE_ADDRESS ?>
                        </p>

                        <div class="app-badges d-flex flex-column gap-2" style="gap: 10px;">
                            <a href="#" class="trigger-app-modal d-inline-block">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" style="height: 38px;">
                            </a>
                            <a href="#" class="trigger-app-modal d-inline-block mt-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" style="height: 38px;">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top pt-4 mt-3 text-center" style="border-color: rgba(255,255,255,0.1) !important;">
                <p style="font-size: 13px; color: #64748b; margin: 0;">
                    &copy; <?= date('Y') ?> QGMS &bull; Run by QGM Inc. System Provider for Non-Profit Aid Logistics &amp; IK Campaigns. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Coming Soon Modal for Apps -->
    <div id="app-download-modal" class="qgms-modal-overlay">
        <div class="qgms-modal-card">
            <div class="qgms-modal-stripe"></div>
            <div class="qgms-modal-icon">
                <i class="fa fa-mobile"></i>
            </div>
            <h3 class="qgms-modal-title">Coming Soon!</h3>
            <p class="qgms-modal-desc">
                We are working diligently to bring the official QGMS mobile application to your iOS and Android devices. The apps are currently in final refinement. Stay tuned!
            </p>
            <button id="close-app-modal" type="button" class="qgms-modal-btn">Got it, thanks!</button>
        </div>
    </div>

    <!-- Persistent Background Audio Player -->
    <audio id="bg-music-player" loop preload="auto">
        <source src="audio/background_music.mpeg" type="audio/mpeg">
        <source src="audio/background_music.mpeg" type="audio/mp3">
    </audio>

    <!-- Floating Audio / Accessibility Button -->
    <button class="sound-toggle-btn" id="sound-toggle" title="Play / Mute Background Music" aria-label="Toggle Background Music">
        <i class="fa fa-volume-off" id="sound-toggle-icon"></i>
    </button>

    <!-- Core Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/slick.min.js"></script>

    <script>
    // Newsletter submission AJAX
    document.getElementById('newsletter-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const msg = document.getElementById('newsletter-msg');
        const formData = new FormData(form);

        fetch('api/newsletter.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            msg.style.display = 'block';
            if (data.success) {
                msg.style.color = '#10b981';
                msg.textContent = data.message;
                form.reset();
            } else {
                msg.style.color = '#ef4444';
                msg.textContent = data.error || 'Subscription failed.';
            }
        })
        .catch(() => {
            msg.style.display = 'block';
            msg.style.color = '#ef4444';
            msg.textContent = 'Server connection error. Please try again.';
        });
    });

    // Background Audio Controller for /audio/background_music.mpeg
    (function() {
        const audio = document.getElementById('bg-music-player');
        const btn = document.getElementById('sound-toggle');
        const icon = document.getElementById('sound-toggle-icon');
        if (!audio || !btn || !icon) return;

        // Set soothing ambient volume
        audio.volume = 0.35;

        const isIntroPage = window.location.pathname.indexOf('intro.php') !== -1;
        const isEnabled = localStorage.getItem('qgms_audio_enabled') === 'true';

        // Resume playback position across pages seamlessly
        const savedPos = parseFloat(sessionStorage.getItem('qgms_audio_pos') || '0');
        if (!isNaN(savedPos) && savedPos > 0) {
            audio.currentTime = savedPos;
        }

        // Save position periodically & on unload
        setInterval(function() {
            if (!audio.paused && audio.currentTime > 0) {
                sessionStorage.setItem('qgms_audio_pos', audio.currentTime);
            }
        }, 1500);

        window.addEventListener('beforeunload', function() {
            if (!audio.paused && audio.currentTime > 0) {
                sessionStorage.setItem('qgms_audio_pos', audio.currentTime);
            }
        });

        function updateUI(playing) {
            if (playing) {
                icon.className = 'fa fa-volume-up';
                btn.classList.add('playing');
                btn.setAttribute('title', 'Mute Background Music');
            } else {
                icon.className = 'fa fa-volume-off';
                btn.classList.remove('playing');
                btn.setAttribute('title', 'Play Background Music');
            }
        }

        function playMusic() {
            audio.play().then(function() {
                localStorage.setItem('qgms_audio_enabled', 'true');
                updateUI(true);
            }).catch(function(err) {
                console.log('Audio playback requires user interaction:', err);
                updateUI(false);
            });
        }

        function pauseMusic() {
            audio.pause();
            localStorage.setItem('qgms_audio_enabled', 'false');
            updateUI(false);
        }

        // Manual button click toggles audio
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (audio.paused) {
                playMusic();
            } else {
                pauseMusic();
            }
        });

        // Autoplay if user previously enabled it and not on intro page
        if (isEnabled && !isIntroPage) {
            const promise = audio.play();
            if (promise !== undefined) {
                promise.then(function() {
                    updateUI(true);
                }).catch(function() {
                    // Browser policy prevented autoplay before interaction: trigger on first user click
                    const firstClickUnlock = function() {
                        if (localStorage.getItem('qgms_audio_enabled') === 'true') {
                            audio.play().then(function() {
                                updateUI(true);
                            });
                        }
                        document.removeEventListener('click', firstClickUnlock);
                    };
                    document.addEventListener('click', firstClickUnlock, { once: true });
                });
            }
        } else {
            updateUI(false);
        }
    })();
    </script>
</body>
</html>
