// script.js - Version finale avec noir par défaut - CORRIGÉ

// ===== VARIABLES GLOBALES =====
let currentPdfFile = '';
let currentGalleryImages = [];
let currentGalleryIndex = 0;
let pdfZoom = 0.9;
const zoomStep = 0.1; // AJOUTÉ
let isImageZoomed = false;
let isTransitioningTheme = false;

// ===== FONCTIONS MODAUX (DÉPLACÉES AU DÉBUT) =====
function openPdfModal(pdfFile) {
    currentPdfFile = pdfFile;
    const viewer = document.getElementById('pdfViewer');
    const modal = document.getElementById('pdfModal');
    
    if (!viewer || !modal) {
        console.error('Élément PDF modal non trouvé');
        return;
    }
    
    // Nettoyer URL
    let cleanPdfUrl = pdfFile.split('#')[0];
    viewer.src = `${cleanPdfUrl}#zoom=90&toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0`;
    pdfZoom = 0.9;
    
    // Animation d'ouverture
    modal.style.opacity = '0';
    modal.style.display = 'flex';
    
    requestAnimationFrame(() => {
        modal.classList.add('active');
        modal.style.opacity = '1';
        document.body.style.overflow = 'hidden';
    });
}

function openGalleryModal(images) {
    if (!images || images.length === 0) return;
    
    const modal = document.getElementById('galleryModal');
    if (!modal) {
        console.error('Élément gallery modal non trouvé');
        return;
    }
    
    currentGalleryImages = images;
    currentGalleryIndex = 0;
    isImageZoomed = false;
    
    // Mettre à jour l'interface
    const totalSlides = document.getElementById('totalSlides');
    const currentSlide = document.getElementById('currentSlide');
    
    if (totalSlides) totalSlides.textContent = images.length;
    if (currentSlide) currentSlide.textContent = '1';
    
    updateGallerySlide();
    generateGalleryThumbnails(images);
    
    // Animation d'ouverture
    modal.style.opacity = '0';
    modal.style.display = 'flex';
    
    requestAnimationFrame(() => {
        modal.classList.add('active');
        modal.style.opacity = '1';
        document.body.style.overflow = 'hidden';
    });
}

// AJOUT : Fonctions de zoom PDF manquantes
function zoomPdfIn() {
    pdfZoom = Math.min(pdfZoom + zoomStep, 2.0); // Max 200%
    const viewer = document.getElementById('pdfViewer');
    if (viewer && currentPdfFile) {
        viewer.src = `${currentPdfFile.split('#')[0]}#zoom=${pdfZoom * 100}&toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0`;
    }
}

function zoomPdfOut() {
    pdfZoom = Math.max(pdfZoom - zoomStep, 0.5); // Min 50%
    const viewer = document.getElementById('pdfViewer');
    if (viewer && currentPdfFile) {
        viewer.src = `${currentPdfFile.split('#')[0]}#zoom=${pdfZoom * 100}&toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0`;
    }
}

// ===== INITIALISATION =====
document.addEventListener('DOMContentLoaded', function() {
    
    // === THÈME TOGGLE - NOIR PAR DÉFAUT ===
    const themeToggle = document.getElementById('themeToggle');
    const root = document.documentElement;
    
    if (themeToggle) {
        // Fonction pour appliquer le thème sans reflow
        const applyTheme = (theme) => {
            if (isTransitioningTheme) return;
            isTransitioningTheme = true;
            
            // Définir la transition sur le body
            document.body.style.transition = 'background-color 0.4s ease, color 0.4s ease';
            root.style.transition = '--primary-color 0.4s ease, --secondary-color 0.4s ease, --text-color 0.4s ease, --bg-color 0.4s ease';
            
            // Appliquer le thème
            const isDark = theme === 'dark';
            document.body.classList.toggle('dark-theme', isDark);
            themeToggle.classList.toggle('active', isDark);
            
            // Sauvegarder
            localStorage.setItem('theme', theme);
            
            // Nettoyer après la transition
            setTimeout(() => {
                document.body.style.transition = '';
                root.style.transition = '';
                isTransitioningTheme = false;
            }, 400);
        };
        
        // DÉTERMINER LE THÈME INITIAL
        const savedTheme = localStorage.getItem('theme');
        const hasUserMadeChoice = savedTheme !== null;
        
        let initialTheme;
        if (hasUserMadeChoice) {
            // L'utilisateur a déjà choisi, on respecte son choix
            initialTheme = savedTheme;
        } else {
            // PREMIÈRE VISITE : NOIR par défaut
            initialTheme = 'dark';
            localStorage.setItem('theme', 'dark');
        }
        
        // Appliquer sans transition au chargement
        document.body.classList.toggle('dark-theme', initialTheme === 'dark');
        themeToggle.classList.toggle('active', initialTheme === 'dark');
        
        // Gestion du clic avec animation fluide
        themeToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Animation du bouton
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
            
            // Basculer le thème
            const currentTheme = document.body.classList.contains('dark-theme') ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            applyTheme(newTheme);
        });
        
        // Écouter les changements système (pour les nouveaux utilisateurs seulement)
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            // Seulement si l'utilisateur n'a pas encore fait de choix
            if (!hasUserMadeChoice) {
                // Optionnel : suivre le système, mais on garde noir par défaut
            }
        });
    }
    
    // === MENU MOBILE OPTIMISÉ ===
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileNavOverlay = document.querySelector('.mobile-nav-overlay');
    const mobileNav = document.querySelector('.mobile-nav');
    
    if (mobileMenuBtn && mobileNavOverlay && mobileNav) {
        // Configurer les transitions
        mobileNav.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
        mobileNavOverlay.style.transition = 'opacity 0.3s ease';
        
        // Mesurer le header
        let headerHeight = 0;
        const header = document.querySelector('.header');
        if (header) {
            headerHeight = header.offsetHeight;
            root.style.setProperty('--scroll-padding', headerHeight + 20 + 'px');
        }
        
        // Fonction pour ouvrir/fermer le menu
        const toggleMobileMenu = (open) => {
            // Accessibilité : l'état du bouton doit suivre l'ouverture réelle
            mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            mobileMenuBtn.setAttribute('aria-label', open
                ? 'Fermer le menu de navigation'
                : 'Ouvrir le menu de navigation');
            if (open) {
                mobileNavOverlay.style.display = 'block';
                mobileNav.style.display = 'flex';
                
                requestAnimationFrame(() => {
                    mobileMenuBtn.classList.add('active');
                    mobileNavOverlay.classList.add('active');
                    mobileNav.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            } else {
                mobileMenuBtn.classList.remove('active');
                mobileNavOverlay.classList.remove('active');
                mobileNav.classList.remove('active');
                document.body.style.overflow = '';
                
                setTimeout(() => {
                    mobileNavOverlay.style.display = '';
                    mobileNav.style.display = '';
                }, 300);
            }
        };
        
        // Gestion du clic (CORRIGÉ : fonction fléchée pour préserver le contexte)
        mobileMenuBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const isActive = mobileMenuBtn.classList.contains('active');
            toggleMobileMenu(!isActive);
        });
        
        // Fermeture
        document.querySelector('.mobile-nav-close')?.addEventListener('click', () => toggleMobileMenu(false));
        
        // Fermer au clic sur lien
        document.querySelectorAll('.mobile-nav a').forEach(link => {
            link.addEventListener('click', () => {
                setTimeout(() => toggleMobileMenu(false), 100);
            });
        });
        
        // Fermer en cliquant en dehors
        mobileNavOverlay.addEventListener('click', function(e) {
            if (e.target === this) toggleMobileMenu(false);
        });
        
        // Touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileNavOverlay.classList.contains('active')) {
                toggleMobileMenu(false);
            }
        });
    }
    
    // === SCROLL TO TOP ===
    window.scrollToTop = function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return false;
    };
    
    // === INITIALISATIONS ===
    initClickableCards();
    initModalEvents();
    initSmoothAnimations();
});

// ===== ANIMATIONS DOUCES POUR LES ÉLÉMENTS =====
function initSmoothAnimations() {
    // Animation des cartes au survol
    const cards = document.querySelectorAll('.pdf-card, .gallery-card');
    
    cards.forEach(card => {
        card.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
        
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
    
    // Animation des boutons
    const buttons = document.querySelectorAll('.btn, .close-btn, .gallery-nav, .download-btn');
    buttons.forEach(btn => {
        btn.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
        
        btn.addEventListener('mousedown', function() {
            this.style.transform = 'scale(0.95)';
        });
        
        btn.addEventListener('mouseup', function() {
            this.style.transform = '';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
}

// ===== CARTES CLIQUABLES =====
function initClickableCards() {
    // PDF Cards avec animation de clic
    document.querySelectorAll('.pdf-card').forEach(card => {
        // CORRIGÉ : Vérification de l'attribut data-pdf
        if (!card.dataset.pdf) {
            console.warn('Carte PDF sans attribut data-pdf', card);
            return;
        }
        
        card.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Animation de clic
            this.style.transform = 'scale(0.98)';
            // Le titre de la modale reprend celui de la carte (reste synchronisé)
            const titre = this.querySelector('.pdf-card-title');
            const cible = document.getElementById('pdfTitle');
            if (titre && cible) { cible.textContent = titre.textContent.trim(); }
            setTimeout(() => {
                this.style.transform = '';
                openPdfModal(this.dataset.pdf);
            }, 150);
        });
    });
    
    // Gallery Cards avec animation de clic
    document.querySelectorAll('.gallery-card').forEach(card => {
        // CORRIGÉ : Vérification de l'attribut data-gallery
        if (!card.dataset.gallery) {
            console.warn('Carte galerie sans attribut data-gallery', card);
            return;
        }
        
        try {
            const galleryData = JSON.parse(card.dataset.gallery);
            if (!Array.isArray(galleryData)) {
                console.error('data-gallery doit être un tableau JSON', card);
                return;
            }
            
            card.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Animation de clic
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                    openGalleryModal(galleryData);
                }, 150);
            });
        } catch (error) {
            console.error('Erreur de parsing JSON pour data-gallery:', card.dataset.gallery, error);
        }
    });
}

function downloadPdf() {
    if (!currentPdfFile) {
        console.warn('Aucun PDF sélectionné pour le téléchargement');
        return;
    }
    
    // Animation du bouton
    const btn = document.querySelector('.download-btn');
    if (btn) {
        btn.style.transform = 'scale(0.95)';
        setTimeout(() => btn.style.transform = '', 200);
    }
    
    // Téléchargement
    setTimeout(() => {
        try {
            const link = document.createElement('a');
            link.href = currentPdfFile;
            link.download = currentPdfFile.split('/').pop();
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } catch (error) {
            console.error('Erreur lors du téléchargement:', error);
        }
    }, 150);
}

function closePdfModal() {
    const modal = document.getElementById('pdfModal');
    const viewer = document.getElementById('pdfViewer');
    
    if (!modal) return;
    
    // Animation de fermeture
    modal.style.opacity = '0';
    
    setTimeout(() => {
        modal.classList.remove('active');
        modal.style.display = '';
        modal.style.opacity = '';
        document.body.style.overflow = '';
        
        if (viewer) viewer.src = '';
        currentPdfFile = '';
        pdfZoom = 0.9;
    }, 300);
}

function generateGalleryThumbnails(images) {
    const thumbsContainer = document.getElementById('galleryThumbnails');
    if (!thumbsContainer) return;
    
    thumbsContainer.innerHTML = '';
    
    images.forEach((img, index) => {
        const thumb = document.createElement('div');
        thumb.className = 'gallery-thumb' + (index === 0 ? ' active' : '');
        thumb.style.backgroundImage = `url('${img}')`;
        thumb.dataset.index = index;
        thumb.style.transition = 'transform 0.2s ease, border-color 0.2s ease';
        
        thumb.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.transform = 'scale(1.05)';
            }
        });
        
        thumb.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
        
        thumb.addEventListener('click', function(e) {
            e.stopPropagation();
            const idx = parseInt(this.dataset.index);
            
            // Animation du clic
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
                
                if (currentGalleryIndex !== idx) {
                    currentGalleryIndex = idx;
                    updateGallerySlide();
                }
            }, 150);
        });
        
        thumbsContainer.appendChild(thumb);
    });
}

function updateGallerySlide() {
    const imgElement = document.getElementById('galleryImage');
    
    if (!imgElement || currentGalleryImages.length === 0) return;
    
    // Vérification que l'index est valide
    if (currentGalleryIndex < 0 || currentGalleryIndex >= currentGalleryImages.length) {
        currentGalleryIndex = 0;
    }
    
    // Animation de transition
    imgElement.style.opacity = '0';
    
    setTimeout(() => {
        if (isImageZoomed) {
            imgElement.classList.remove('zoomed');
            isImageZoomed = false;
        }
        
        imgElement.src = currentGalleryImages[currentGalleryIndex];
    
        // CORRIGÉ : Vérification avant d'accéder à l'élément
        const currentSlide = document.getElementById('currentSlide');
        if (currentSlide) currentSlide.textContent = currentGalleryIndex + 1;
        
        // Mettre à jour les miniatures
        document.querySelectorAll('.gallery-thumb').forEach((thumb, idx) => {
            const isActive = idx === currentGalleryIndex;
            thumb.classList.toggle('active', isActive);
            thumb.style.transform = isActive ? 'scale(1.1)' : '';
        });
        
        // Réapparition en douceur
        requestAnimationFrame(() => {
            imgElement.style.opacity = '1';
        });
    }, 200);
}

function navigateGallery(direction) {
    if (currentGalleryImages.length === 0) return;
    
    const total = currentGalleryImages.length;
    let newIndex = (currentGalleryIndex + direction + total) % total;
    
    if (newIndex !== currentGalleryIndex) {
        currentGalleryIndex = newIndex;
        updateGallerySlide();
    }
}

function closeGalleryModal() {
    const modal = document.getElementById('galleryModal');
    if (!modal) return;
    
    // Animation de fermeture
    modal.style.opacity = '0';
    
    setTimeout(() => {
        modal.classList.remove('active');
        modal.style.display = '';
        modal.style.opacity = '';
        document.body.style.overflow = '';
        
        currentGalleryImages = [];
        currentGalleryIndex = 0;
        isImageZoomed = false;
    }, 300);
}

// ===== FERMETURE DES MODALS =====
function closeModal(modalId) {
    if (modalId === 'pdfModal') {
        closePdfModal();
    } else if (modalId === 'galleryModal') {
        closeGalleryModal();
    }
}

// ===== INITIALISATION DES ÉVÉNEMENTS MODAUX =====
function initModalEvents() {
    // Navigation galerie avec animation
    const prevBtn = document.querySelector('.gallery-nav.prev');
    const nextBtn = document.querySelector('.gallery-nav.next');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            
            // Animation du bouton
            this.style.transform = 'scale(0.9)';
            setTimeout(() => {
                this.style.transform = '';
                navigateGallery(-1);
            }, 150);
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            
            // Animation du bouton
            this.style.transform = 'scale(0.9)';
            setTimeout(() => {
                this.style.transform = '';
                navigateGallery(1);
            }, 150);
        });
    }
    
    // Boutons fermeture
    document.querySelectorAll('.close-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            
            const modal = this.closest('.modal');
            if (modal) {
                closeModal(modal.id);
            }
        });
    });
    
    // Fermer en cliquant sur l'overlay
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                const modal = this.parentElement;
                if (modal && modal.classList.contains('modal')) {
                    closeModal(modal.id);
                }
            }
        });
    });
    
    // Navigation clavier globale
    document.addEventListener('keydown', function(e) {
        // Galerie
        const galleryModal = document.getElementById('galleryModal');
        if (galleryModal?.classList.contains('active')) {
            switch(e.key) {
                case 'ArrowLeft':
                    e.preventDefault();
                    navigateGallery(-1);
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    navigateGallery(1);
                    break;
                case 'Escape':
                    e.preventDefault();
                    closeModal('galleryModal');
                    break;
            }
        }
        
        // PDF
        const pdfModal = document.getElementById('pdfModal');
        if (pdfModal?.classList.contains('active')) {
            switch(e.key) {
                case 'Escape':
                    e.preventDefault();
                    closeModal('pdfModal');
                    break;
                case '+':
                case '=':
                    e.preventDefault();
                    zoomPdfIn();
                    break;
                case '-':
                    e.preventDefault();
                    zoomPdfOut();
                    break;
            }
        }
    });
}

// ===== GESTION DES TRANSITIONS AU CHARGEMENT =====
window.addEventListener('load', function() {
    // Activer les transitions après le chargement
    setTimeout(() => {
        document.body.classList.add('transitions-enabled');
    }, 100);
    
    // Réinitialiser les variables
    pdfZoom = 0.9;
    currentPdfFile = '';
    currentGalleryImages = [];
    currentGalleryIndex = 0;
    isImageZoomed = false;
});

// Gestion des erreurs
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
});

// EXPOSER LES FONCTIONS GLOBALES (pour le HTML)
window.openPdfModal = openPdfModal;
window.openGalleryModal = openGalleryModal;
window.downloadPdf = downloadPdf;
window.zoomPdfIn = zoomPdfIn;
window.zoomPdfOut = zoomPdfOut;
window.closePdfModal = closePdfModal;
window.closeGalleryModal = closeGalleryModal;