<?php
/**
 * Template: Hero Video para Black Friday
 * 
 * Este template muestra un video hero en lugar del carousel de imágenes
 * Para usar este template, incluirlo en front-page.php
 */
?>

<!-- Hero Video Black Friday -->
<section id="bf-hero-video" class="black-friday-video-hero">
    <div class="video-container">
        <video 
            class="hero-video" 
            autoplay 
            muted 
            loop 
            playsinline
            poster="/wp-content/uploads/black-friday/video-poster.jpg"
        >
            <source src="/wp-content/uploads/black-friday/hero-video.mp4" type="video/mp4">
            <source src="/wp-content/uploads/black-friday/hero-video.webm" type="video/webm">
            <!-- Fallback para navegadores sin soporte de video -->
            <img src="/wp-content/uploads/black-friday/video-poster.jpg" alt="Black Friday Hero">
        </video>
        
        <!-- Overlay con contenido -->
        <div class="video-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title" data-aos="fade-down">
                        🔥 BLACK FRIDAY 2024
                    </h1>
                    <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">
                        Descuentos de hasta <span class="highlight">50%</span>
                    </p>
                    <div class="hero-cta" data-aos="zoom-in" data-aos-delay="400">
                        <a href="/productos/?on_sale=1" class="btn btn-primary btn-lg">
                            Ver Todas las Ofertas
                        </a>
                        <a href="#black-friday-banners" class="btn btn-outline btn-lg">
                            Explorar Categorías
                        </a>
                    </div>
                    <!-- Contador regresivo opcional -->
                    <div class="countdown-container" data-aos="fade-up" data-aos-delay="600">
                        <p class="countdown-label">Ofertas terminan en:</p>
                        <div id="countdown" class="countdown">
                            <div class="time-unit">
                                <span class="time-value" id="days">00</span>
                                <span class="time-label">Días</span>
                            </div>
                            <div class="time-unit">
                                <span class="time-value" id="hours">00</span>
                                <span class="time-label">Horas</span>
                            </div>
                            <div class="time-unit">
                                <span class="time-value" id="minutes">00</span>
                                <span class="time-label">Min</span>
                            </div>
                            <div class="time-unit">
                                <span class="time-value" id="seconds">00</span>
                                <span class="time-label">Seg</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botón de control de audio (opcional) -->
        <button id="toggleAudio" class="audio-toggle" aria-label="Toggle audio">
            <i class="icon-volume-off"></i>
        </button>
        
        <!-- Indicador de scroll -->
        <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="800">
            <span>Scroll</span>
            <div class="arrow-down"></div>
        </div>
    </div>
</section>

<style>
/* ======================================================================
   BLACK FRIDAY HERO VIDEO
   ====================================================================== */

#bf-hero-video {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 600px;
    max-height: 900px;
    overflow: hidden;
    background: #000;
}

/* Contenedor del video */
.video-container {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Video hero */
.hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    object-fit: cover;
    z-index: 1;
}

/* Overlay oscuro sobre el video */
.video-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0.6) 0%,
        rgba(0, 0, 0, 0.4) 50%,
        rgba(0, 0, 0, 0.7) 100%
    );
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

/* Contenido del hero */
.hero-content {
    text-align: center;
    color: #fff;
    padding: 20px;
}

/* Título principal */
.hero-title {
    font-size: 5rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin-bottom: 20px;
    text-shadow: 
        0 0 30px rgba(255, 193, 7, 0.8),
        0 0 60px rgba(255, 193, 7, 0.5),
        0 10px 30px rgba(0, 0, 0, 0.8);
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    from {
        text-shadow: 
            0 0 20px rgba(255, 193, 7, 0.6),
            0 0 40px rgba(255, 193, 7, 0.4),
            0 10px 30px rgba(0, 0, 0, 0.8);
    }
    to {
        text-shadow: 
            0 0 40px rgba(255, 193, 7, 1),
            0 0 80px rgba(255, 193, 7, 0.7),
            0 10px 30px rgba(0, 0, 0, 0.8);
    }
}

/* Subtítulo */
.hero-subtitle {
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 40px;
    text-shadow: 0 4px 15px rgba(0, 0, 0, 0.8);
}

.hero-subtitle .highlight {
    color: #ffc107;
    font-size: 3rem;
    font-weight: 900;
}

/* Botones CTA */
.hero-cta {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-bottom: 50px;
}

.hero-cta .btn {
    padding: 15px 40px;
    font-size: 1.1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 30px;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.hero-cta .btn-primary {
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color: #1a1a1a;
    border: none;
    box-shadow: 0 10px 30px rgba(255, 193, 7, 0.4);
}

.hero-cta .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(255, 193, 7, 0.6);
}

.hero-cta .btn-outline {
    background: transparent;
    color: #fff;
    border: 3px solid #fff;
}

.hero-cta .btn-outline:hover {
    background: #fff;
    color: #1a1a1a;
    transform: translateY(-3px);
}

/* Contador regresivo */
.countdown-container {
    margin-top: 40px;
}

.countdown-label {
    font-size: 1.2rem;
    margin-bottom: 15px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
}

.countdown {
    display: flex;
    gap: 20px;
    justify-content: center;
}

.time-unit {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 193, 7, 0.5);
    border-radius: 10px;
    padding: 15px 25px;
    min-width: 100px;
}

.time-value {
    display: block;
    font-size: 3rem;
    font-weight: 900;
    color: #ffc107;
    text-shadow: 0 0 20px rgba(255, 193, 7, 0.8);
}

.time-label {
    display: block;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 5px;
}

/* Toggle de audio */
.audio-toggle {
    position: absolute;
    bottom: 30px;
    right: 30px;
    z-index: 3;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.audio-toggle:hover {
    background: rgba(255, 193, 7, 0.3);
    border-color: #ffc107;
}

.audio-toggle i {
    font-size: 1.5rem;
    color: #fff;
}

/* Indicador de scroll */
.scroll-indicator {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 3;
    text-align: center;
    color: #fff;
    animation: bounce 2s infinite;
}

.scroll-indicator span {
    display: block;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.arrow-down {
    width: 30px;
    height: 30px;
    margin: 0 auto;
    border-left: 2px solid #ffc107;
    border-bottom: 2px solid #ffc107;
    transform: rotate(-45deg);
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateX(-50%) translateY(0);
    }
    40% {
        transform: translateX(-50%) translateY(-10px);
    }
    60% {
        transform: translateX(-50%) translateY(-5px);
    }
}

/* ======================================================================
   RESPONSIVE
   ====================================================================== */

/* Tablets */
@media (max-width: 992px) {
    #bf-hero-video {
        height: 80vh;
        min-height: 500px;
    }
    
    .hero-title {
        font-size: 3.5rem;
    }
    
    .hero-subtitle {
        font-size: 2rem;
    }
    
    .hero-subtitle .highlight {
        font-size: 2.5rem;
    }
    
    .time-unit {
        padding: 10px 15px;
        min-width: 80px;
    }
    
    .time-value {
        font-size: 2.5rem;
    }
}

/* Móviles */
@media (max-width: 768px) {
    #bf-hero-video {
        height: 70vh;
        min-height: 400px;
    }
    
    .hero-title {
        font-size: 2.5rem;
        letter-spacing: 2px;
    }
    
    .hero-subtitle {
        font-size: 1.5rem;
    }
    
    .hero-subtitle .highlight {
        font-size: 2rem;
    }
    
    .hero-cta {
        flex-direction: column;
        gap: 15px;
    }
    
    .hero-cta .btn {
        padding: 12px 30px;
        font-size: 1rem;
    }
    
    .countdown {
        gap: 10px;
    }
    
    .time-unit {
        padding: 8px 12px;
        min-width: 70px;
    }
    
    .time-value {
        font-size: 2rem;
    }
    
    .time-label {
        font-size: 0.75rem;
    }
    
    .audio-toggle {
        width: 40px;
        height: 40px;
        bottom: 20px;
        right: 20px;
    }
}

/* Móviles pequeños */
@media (max-width: 480px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
    }
    
    .countdown {
        gap: 8px;
    }
    
    .time-unit {
        padding: 6px 10px;
        min-width: 60px;
    }
    
    .time-value {
        font-size: 1.5rem;
    }
}
</style>

<script>
// Contador regresivo
(function() {
    // Configurar la fecha final (Black Friday 2024 - ejemplo: 29 de noviembre, 11:59 PM)
    const endDate = new Date('November 29, 2024 23:59:59').getTime();
    
    const countdown = setInterval(function() {
        const now = new Date().getTime();
        const distance = endDate - now;
        
        // Cálculos de tiempo
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Actualizar display
        document.getElementById('days').textContent = String(days).padStart(2, '0');
        document.getElementById('hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        
        // Si el contador llega a cero
        if (distance < 0) {
            clearInterval(countdown);
            document.querySelector('.countdown-container').innerHTML = 
                '<p class="countdown-ended">¡Las ofertas han terminado!</p>';
        }
    }, 1000);
    
    // Toggle audio del video (si el video tiene audio)
    const video = document.querySelector('.hero-video');
    const audioToggle = document.getElementById('toggleAudio');
    
    if (audioToggle && video) {
        audioToggle.addEventListener('click', function() {
            if (video.muted) {
                video.muted = false;
                this.innerHTML = '<i class="icon-volume-on"></i>';
            } else {
                video.muted = true;
                this.innerHTML = '<i class="icon-volume-off"></i>';
            }
        });
    }
})();
</script>
