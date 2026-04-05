const header = document.getElementById('header');
if (header) {
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 50);
    });
}


const burger = document.getElementById('burger');
const mobileMenu = document.getElementById('mobileMenu');

if (burger && mobileMenu) {
    burger.addEventListener('click', () => {
        burger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            burger.classList.remove('active');
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
}


const currentPage = window.location.pathname.split('/').pop() || 'index.html';
document.querySelectorAll('.nav-list a, .mobile-menu a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) {
        link.classList.add('active');
    }
});

const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.addEventListener('DOMContentLoaded', () => {
    const animateSelectors = [
        '.advantage-card', '.attraction-card', '.attr-card',
        '.price-card', '.package-card', '.event-card',
        '.step-card', '.included-item', '.info-item',
        '.contact-card', '.timeline-item', '.gallery-item',
        '.section-title', '.section-subtitle',
        '.cta-birthday-inner', '.page-cta-inner',
        '.event-countdown-card', '.contacts-form-wrapper'
    ];

    document.querySelectorAll(animateSelectors.join(', ')).forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `all 0.6s ease ${(i % 6) * 0.08}s`;
        observer.observe(el);
    });
});

document.head.insertAdjacentHTML('beforeend', `
    <style>
        .animate-in {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    </style>
`);

document.querySelectorAll('.attractions-filters .filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.attractions-filters .filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        document.querySelectorAll('.attr-card').forEach(card => {
            if (filter === 'all' || card.dataset.age === filter) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    });
});

document.querySelectorAll('.gallery-filters .filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.gallery-filters .filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        document.querySelectorAll('.gallery-item').forEach(item => {
            if (filter === 'all' || item.dataset.category === filter) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    });
});

document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const period = btn.dataset.period;
        document.querySelectorAll('.weekday-price').forEach(el => {
            el.style.display = period === 'weekday' ? 'inline' : 'none';
        });
        document.querySelectorAll('.weekend-price').forEach(el => {
            el.style.display = period === 'weekend' ? 'inline' : 'none';
        });
    });
});

document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const item = question.parentElement;
        const isActive = item.classList.contains('active');

       
        document.querySelectorAll('.faq-item').forEach(faq => faq.classList.remove('active'));

       
        if (!isActive) {
            item.classList.add('active');
        }
    });
});


function openModal(type) {
    const overlay = document.getElementById('modalOverlay');
    if (overlay) {
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal() {
    const overlay = document.getElementById('modalOverlay');
    if (overlay) {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}


const modalOverlay = document.getElementById('modalOverlay');
if (modalOverlay) {
    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeModal();
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeModal();
        closeLightbox();
    }
});


let currentLightbox = 0;
const galleryItems = [];

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.gallery-item').forEach(item => {
        const caption = item.querySelector('.gallery-item-overlay span');
        galleryItems.push({
            caption: caption ? caption.textContent : ''
        });
    });
});

function openLightbox(index) {
    currentLightbox = index;
    const lightbox = document.getElementById('lightbox');
    const caption = document.getElementById('lightboxCaption');

    if (lightbox) {
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
        if (caption && galleryItems[index]) {
            caption.textContent = galleryItems[index].caption;
        }
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function changeLightbox(direction) {
    currentLightbox += direction;
    if (currentLightbox < 0) currentLightbox = galleryItems.length - 1;
    if (currentLightbox >= galleryItems.length) currentLightbox = 0;

    const caption = document.getElementById('lightboxCaption');
    if (caption && galleryItems[currentLightbox]) {
        caption.textContent = galleryItems[currentLightbox].caption;
    }
}

function initCountdown() {
    const countDays = document.getElementById('countDays');
    const countHours = document.getElementById('countHours');
    const countMinutes = document.getElementById('countMinutes');
    const countSeconds = document.getElementById('countSeconds');

    if (!countDays) return;

    
    const eventDate = new Date();
    eventDate.setDate(eventDate.getDate() + 30);

    function update() {
        const now = new Date();
        const diff = eventDate - now;

        if (diff <= 0) {
            countDays.textContent = '00';
            countHours.textContent = '00';
            countMinutes.textContent = '00';
            countSeconds.textContent = '00';
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        countDays.textContent = String(days).padStart(2, '0');
        countHours.textContent = String(hours).padStart(2, '0');
        countMinutes.textContent = String(minutes).padStart(2, '0');
        countSeconds.textContent = String(seconds).padStart(2, '0');
    }

    update();
    setInterval(update, 1000);
}

document.addEventListener('DOMContentLoaded', initCountdown);


document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[action]').forEach(form => {
        let isAnimating = false;

        form.addEventListener('submit', (e) => {
            if (isAnimating) return;
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            btn.textContent = '✅ Отправлено!';
            btn.style.background = 'linear-gradient(135deg, var(--green), var(--green-dark))';
            btn.disabled = true;

            isAnimating = true;
            setTimeout(() => {
                btn.disabled = false;
                form.requestSubmit();
            }, 1500);
        });
    });
});


function createConfetti() {
    const container = document.getElementById('confetti');
    if (!container) return;

    const colors = ['#FFD700', '#FF4081', '#00E676', '#6B2FA0', '#FF8C00'];

    for (let i = 0; i < 30; i++) {
        const el = document.createElement('div');
        el.style.cssText = `
            position:absolute;
            width:${Math.random() * 10 + 5}px;
            height:${Math.random() * 10 + 5}px;
            background:${colors[Math.floor(Math.random() * colors.length)]};
            border-radius:${Math.random() > 0.5 ? '50%' : '2px'};
            left:${Math.random() * 100}%;
            top:${Math.random() * 100}%;
            opacity:${Math.random() * 0.4 + 0.1};
            animation:confettiFall ${Math.random() * 5 + 5}s linear infinite;
            animation-delay:${Math.random() * 5}s;
            pointer-events:none;
        `;
        container.appendChild(el);
    }
}

document.head.insertAdjacentHTML('beforeend', `
    <style>
        @keyframes confettiFall {
            0% { transform: translateY(-20px) rotate(0deg); opacity: 0; }
            10% { opacity: 0.4; }
            90% { opacity: 0.2; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
    </style>
`);

document.addEventListener('DOMContentLoaded', createConfetti);



let ticketData = {
    plan: '',
    duration: '',
    basePrice: 0,
    count: 1,
    extras: [],
    discount: 0,
    promoApplied: false
};

function getCurrentPeriod() {
    const activeToggle = document.querySelector('.toggle-btn.active');
    return activeToggle ? activeToggle.dataset.period : 'weekday';
}

function getPlanPrice(planName) {
    const period = getCurrentPeriod();
    const cards = document.querySelectorAll('.price-card');
    let price = 0;

    cards.forEach(card => {
        const h3 = card.querySelector('.price-card-header h3');
        if (h3 && h3.textContent.trim() === planName) {
            if (period === 'weekday') {
                const el = card.querySelector('.weekday-price');
                price = parseInt(el.dataset.weekday || el.textContent);
            } else {
                const el = card.querySelector('.weekend-price');
                price = parseInt(el.dataset.weekend || el.textContent);
            }
        }
    });

    return price;
}


function openTicketModal(planName, duration) {
    const price = getPlanPrice(planName);

    ticketData = {
        plan: planName,
        duration: duration,
        basePrice: price,
        count: 1,
        extras: [],
        discount: 0,
        promoApplied: false
    };

  
    document.getElementById('ticketPlanName').textContent = planName;
    document.getElementById('ticketPlanDuration').textContent = duration;
    document.getElementById('ticketPlanPrice').textContent = price.toLocaleString('ru-RU');

    const form = document.getElementById('ticketForm');
    if (form) form.reset();

  
    document.getElementById('ticketChildren').value = 1;
    ticketData.count = 1;

   
    document.querySelectorAll('.ticket-extra-item input').forEach(cb => cb.checked = false);

  
    const promoMsg = document.getElementById('promoMessage');
    if (promoMsg) { promoMsg.textContent = ''; promoMsg.className = 'promo-message'; }

  
    const dateInput = document.getElementById('ticketDate');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }

    
    showStep(1);

 
    recalculateTotal();

   
    const overlay = document.getElementById('ticketModalOverlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}


function closeTicketModal() {
    const overlay = document.getElementById('ticketModalOverlay');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}


document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('ticketModalOverlay');
    if (overlay) {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeTicketModal();
        });
    }
});


function changeCount(delta) {
    const input = document.getElementById('ticketChildren');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 15) val = 15;
    input.value = val;
    ticketData.count = val;
    recalculateTotal();
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.ticket-extra-item input').forEach(cb => {
        cb.addEventListener('change', recalculateTotal);
    });
});

function applyPromo() {
    const promoInput = document.getElementById('ticketPromo');
    const promoMsg = document.getElementById('promoMessage');
    const code = promoInput.value.trim().toUpperCase();

    if (!code) {
        promoMsg.textContent = 'Введите промокод';
        promoMsg.className = 'promo-message error';
        return;
    }

    promoMsg.textContent = 'Проверяем...';
    promoMsg.className = 'promo-message';

    const formData = new FormData();
    formData.append('code', code);

    fetch('/controllers/promo-codes/check.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.valid) {
                ticketData.discount = data.discount;
                ticketData.promoApplied = true;
                promoMsg.textContent = `✅ Промокод применён! Скидка ${data.discount}%`;
                promoMsg.className = 'promo-message success';
                promoInput.disabled = true;
                recalculateTotal();
            } else {
                ticketData.discount = 0;
                ticketData.promoApplied = false;
                promoMsg.textContent = '❌ ' + data.message;
                promoMsg.className = 'promo-message error';
            }
        });
}

function recalculateTotal() {
    const count = parseInt(document.getElementById('ticketChildren').value) || 1;
    ticketData.count = count;

    const baseTotal = ticketData.basePrice * count;

    let extrasTotal = 0;
    ticketData.extras = [];
    document.querySelectorAll('.ticket-extra-item input:checked').forEach(cb => {
        const price = parseInt(cb.dataset.price);
        const name = cb.closest('.ticket-extra-item').querySelector('.ticket-extra-name').textContent;
        const multiply = (cb.value === 'socks' || cb.value === 'cafe');
        const total = multiply ? price * count : price;
        extrasTotal += total;
        ticketData.extras.push({ name, price, total, multiply });
    });

    const subtotal = baseTotal + extrasTotal;
    const discountAmount = ticketData.promoApplied ? Math.round(subtotal * ticketData.discount / 100) : 0;
    const finalTotal = subtotal - discountAmount;

    document.getElementById('totalPlanName').textContent = ticketData.plan;
    document.getElementById('totalCount').textContent = count;
    document.getElementById('totalBase').textContent = baseTotal.toLocaleString('ru-RU') + ' ₽';

    const extrasRow = document.getElementById('totalExtrasRow');
    if (extrasTotal > 0) {
        extrasRow.style.display = 'flex';
        document.getElementById('totalExtras').textContent = '+' + extrasTotal.toLocaleString('ru-RU') + ' ₽';
    } else {
        extrasRow.style.display = 'none';
    }

    const discountRow = document.getElementById('totalDiscountRow');
    if (discountAmount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('totalDiscount').textContent = '-' + discountAmount.toLocaleString('ru-RU') + ' ₽';
    } else {
        discountRow.style.display = 'none';
    }

    document.getElementById('totalFinal').textContent = finalTotal.toLocaleString('ru-RU') + ' ₽';

    document.getElementById('ticketPlanPrice').textContent = (ticketData.basePrice * count).toLocaleString('ru-RU');

    ticketData.finalTotal = finalTotal;
    ticketData.discountAmount = discountAmount;
    ticketData.extrasTotal = extrasTotal;
}

function goToStep2(e) {
    e.preventDefault();
    recalculateTotal();

    document.getElementById('summaryPlan').textContent = ticketData.plan;
    document.getElementById('summaryDuration').textContent = ticketData.duration;
    document.getElementById('summaryChildren').textContent = ticketData.count;
    document.getElementById('summaryName').textContent = document.getElementById('ticketName').value;
    document.getElementById('summaryPhone').textContent = document.getElementById('ticketPhone').value;
    document.getElementById('summaryEmail').textContent = document.getElementById('ticketEmail').value;

    const dateVal = document.getElementById('ticketDate').value;
    const dateObj = new Date(dateVal + 'T00:00:00');
    const formatted = dateObj.toLocaleDateString('ru-RU', { day: 'numeric', month: 'long', year: 'numeric', weekday: 'long' });
    document.getElementById('summaryDate').textContent = formatted;

    document.getElementById('summaryTime').textContent = document.getElementById('ticketTime').value;

    const ageSelect = document.getElementById('ticketAge');
    document.getElementById('summaryAge').textContent = ageSelect.options[ageSelect.selectedIndex].text;

    const extrasSection = document.getElementById('summaryExtrasSection');
    const extrasList = document.getElementById('summaryExtrasList');
    extrasList.innerHTML = '';

    if (ticketData.extras.length > 0) {
        extrasSection.style.display = 'block';
        ticketData.extras.forEach(ext => {
            const row = document.createElement('div');
            row.className = 'summary-row';
            row.innerHTML = `<span>${ext.name}</span><span>+${ext.total.toLocaleString('ru-RU')} ₽</span>`;
            extrasList.appendChild(row);
        });
    } else {
        extrasSection.style.display = 'none';
    }

    const comment = document.getElementById('ticketComment').value.trim();
    const commentSection = document.getElementById('summaryCommentSection');
    if (comment) {
        commentSection.style.display = 'block';
        document.getElementById('summaryComment').textContent = comment;
    } else {
        commentSection.style.display = 'none';
    }

    document.getElementById('summaryTotal').textContent = ticketData.finalTotal.toLocaleString('ru-RU') + ' ₽';

    showStep(2);
}

function backToStep1() {
    showStep(1);
}

function submitTicket() {
    const btn = document.querySelector('#ticketStep2 .btn-primary');
    btn.disabled = true;
    btn.textContent = 'Отправляем...';

    const ageSelect = document.getElementById('ticketAge');
    const extrasStr = ticketData.extras.map(e => e.name).join(', ');

    const formData = new FormData();
    formData.append('name',           document.getElementById('ticketName').value);
    formData.append('phone',          document.getElementById('ticketPhone').value);
    formData.append('email',          document.getElementById('ticketEmail').value);
    formData.append('visit_date',     document.getElementById('ticketDate').value);
    formData.append('visit_time',     document.getElementById('ticketTime').value);
    formData.append('plan',           ticketData.plan);
    formData.append('children_count', ticketData.count);
    formData.append('children_age',   ageSelect.options[ageSelect.selectedIndex].text);
    formData.append('extras',         extrasStr);
    formData.append('promo_code',     document.getElementById('ticketPromo').value.trim().toUpperCase());
    formData.append('discount',       ticketData.discount);
    formData.append('total_price',    ticketData.finalTotal);
    formData.append('comment',        document.getElementById('ticketComment').value);

    fetch('/controllers/orders/create.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('orderNumber').textContent = data.order_id;
                document.getElementById('successPlan').textContent = ticketData.plan;

                const dateVal = document.getElementById('ticketDate').value;
                const dateObj = new Date(dateVal + 'T00:00:00');
                document.getElementById('successDate').textContent = dateObj.toLocaleDateString('ru-RU', { day: 'numeric', month: 'short' });
                document.getElementById('successTime').textContent = document.getElementById('ticketTime').value;
                document.getElementById('successTotal').textContent = ticketData.finalTotal.toLocaleString('ru-RU') + ' ₽';

                showStep(3);
            } else {
                alert('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
                btn.disabled = false;
                btn.textContent = 'Оформить заказ ✓';
            }
        })
        .catch(() => {
            alert('Ошибка соединения с сервером');
            btn.disabled = false;
            btn.textContent = 'Оформить заказ ✓';
        });
}

function printTicket() {
    window.print();
}

function showStep(step) {
    document.querySelectorAll('.ticket-step').forEach(s => s.style.display = 'none');
    document.getElementById('ticketStep' + step).style.display = 'block';

    document.querySelectorAll('.ticket-progress-step').forEach(s => {
        const sStep = parseInt(s.dataset.step);
        s.classList.remove('active', 'completed');
        if (sStep === step) s.classList.add('active');
        if (sStep < step) s.classList.add('completed');
    });

    const fill1 = document.getElementById('progressFill');
    const fill2 = document.getElementById('progressFill2');

    if (fill1) fill1.style.width = step >= 2 ? '100%' : '0';
    if (fill2) fill2.style.width = step >= 3 ? '100%' : '0';

    const modal = document.querySelector('.ticket-modal');
    if (modal) modal.scrollTop = 0;
}