<?php require_once 'components/core.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цены — Фанки Манки</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    
    <?php require 'components/header.php'?>

    <?php require 'components/mobile-menu.php' ?>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <nav class="breadcrumbs"><a href="index.php">Главная</a><span>/</span><span>Цены</span></nav>
                <h1 class="page-hero-title">Цены и <span>билеты</span></h1>
                <p class="page-hero-subtitle">Выберите подходящий тариф и проведите время с удовольствием</p>
            </div>
        </div>
        <div class="page-hero-wave">
            <svg viewBox="0 0 1440 120" fill="none"><path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="var(--purple-dark)"/></svg>
        </div>
    </section>

    <!-- ТАРИФЫ -->
    <section class="section prices-section">
        <div class="container">

            <div class="prices-toggle">
                <button class="toggle-btn active" data-period="weekday">Будни</button>
                <button class="toggle-btn" data-period="weekend">Выходные</button>
            </div>

            <div class="prices-grid">

                <!-- Стандарт -->
                <div class="price-card" id="priceStandard">
                    <div class="price-card-header">
                        <span class="price-card-emoji"></span>
                        <h3>Стандарт</h3>
                        <p>Для знакомства с парком</p>
                    </div>
                    <div class="price-card-price">
                        <span class="price-amount weekday-price" data-weekday="590">590</span>
                        <span class="price-amount weekend-price" data-weekend="790" style="display:none;">790</span>
                        <span class="price-currency">₽</span>
                        <span class="price-period">/ 2 часа</span>
                    </div>
                    <ul class="price-card-features">
                        <li class="included">✅ Доступ к игровым зонам</li>
                        <li class="included">✅ Лабиринт приключений</li>
                        <li class="included">✅ Батутная арена</li>
                        <li class="excluded">❌ Скалодром</li>
                        <li class="excluded">❌ VR-арена</li>
                        <li class="excluded">❌ Верёвочный парк</li>
                        <li class="excluded">❌ Квест-комнаты</li>
                    </ul>
                    <button class="btn btn-secondary price-card-btn"
                            onclick="openTicketModal('Стандарт', '2 часа')"
                    >Купить билет</button>
                </div>

                <!-- Безлимит -->
                <div class="price-card price-card-popular" id="priceUnlimited">
                    <div class="price-card-badge"> Популярный</div>
                    <div class="price-card-header">
                        <span class="price-card-emoji"></span>
                        <h3>Безлимит</h3>
                        <p>Полный доступ ко всему</p>
                    </div>
                    <div class="price-card-price">
                        <span class="price-amount weekday-price" data-weekday="990">990</span>
                        <span class="price-amount weekend-price" data-weekend="1290" style="display:none;">1290</span>
                        <span class="price-currency">₽</span>
                        <span class="price-period">/ весь день</span>
                    </div>
                    <ul class="price-card-features">
                        <li class="included">✅ Все игровые зоны</li>
                        <li class="included">✅ Лабиринт приключений</li>
                        <li class="included">✅ Батутная арена</li>
                        <li class="included">✅ Скалодром</li>
                        <li class="included">✅ VR-арена (1 сеанс)</li>
                        <li class="included">✅ Верёвочный парк</li>
                        <li class="excluded">❌ Квест-комнаты</li>
                    </ul>
                    <button class="btn btn-primary price-card-btn"
                            onclick="openTicketModal('Безлимит', 'Весь день')"
                    >Купить билет</button>
                </div>

                <!-- VIP -->
                <div class="price-card" id="priceVIP">
                    <div class="price-card-header">
                        <span class="price-card-emoji"></span>
                        <h3>VIP</h3>
                        <p>Максимум впечатлений</p>
                    </div>
                    <div class="price-card-price">
                        <span class="price-amount weekday-price" data-weekday="1490">1490</span>
                        <span class="price-amount weekend-price" data-weekend="1890" style="display:none;">1890</span>
                        <span class="price-currency">₽</span>
                        <span class="price-period">/ весь день</span>
                    </div>
                    <ul class="price-card-features">
                        <li class="included">✅ Все игровые зоны</li>
                        <li class="included">✅ Все аттракционы</li>
                        <li class="included">✅ VR-арена (безлимит)</li>
                        <li class="included">✅ Квест-комнаты</li>
                        <li class="included">✅ Напиток + снэк</li>
                        <li class="included">✅ Фото на память</li>
                        <li class="included">✅ Приоритет без очереди</li>
                    </ul>
                    <button class="btn btn-secondary price-card-btn"
                            onclick="openTicketModal('VIP', 'Весь день')"
                    >Купить билет</button>
                </div>
            </div>

            <!-- ДОПЛНИТЕЛЬНАЯ ИНФОРМАЦИЯ -->
            <div class="prices-info">
                <h2 class="section-title">Важная <span>информация</span></h2>
                <div class="prices-info-grid">
                    <div class="info-item">
                        <span class="info-icon"></span>
                        <h4>Дети до 1 года</h4>
                        <p>Бесплатно в сопровождении взрослого</p>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"></span>
                        <h4>Сопровождающий</h4>
                        <p>Один взрослый с ребёнком — бесплатно</p>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"></span>
                        <h4>Носки</h4>
                        <p>Антискользящие носки обязательны. Можно купить у нас — 150 ₽</p>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"></span>
                        <h4>Оплата</h4>
                        <p>Наличные, карта, СБП. Возврат — за 24 часа</p>
                    </div>
                </div>
            </div>

            <!-- FAQ -->
            <div class="faq-section">
                <h2 class="section-title">Частые <span>вопросы</span></h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question"><span>Можно ли продлить время пребывания?</span><span class="faq-icon">+</span></div>
                        <div class="faq-answer"><p>Да! Вы можете доплатить за дополнительное время на кассе. Стоимость — 200 ₽ за каждый дополнительный час.</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question"><span>Нужна ли предварительная запись?</span><span class="faq-icon">+</span></div>
                        <div class="faq-answer"><p>Для обычного посещения запись не нужна. Для дней рождения и групповых визитов рекомендуем бронировать заранее по телефону.</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question"><span>Можно ли взрослым на аттракционы?</span><span class="faq-icon">+</span></div>
                        <div class="faq-answer"><p>Взрослые могут сопровождать ребёнка в игровых зонах бесплатно. Для использования аттракционов — нужен отдельный билет (500 ₽).</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question"><span>Есть ли скидки для многодетных семей?</span><span class="faq-icon">+</span></div>
                        <div class="faq-answer"><p>Да, многодетные семьи получают скидку 20% при предъявлении удостоверения. Также действуют скидки для именинников — 30% в день рождения и 3 дня после.</p></div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question"><span>Можно ли принести свою еду?</span><span class="faq-icon">+</span></div>
                        <div class="faq-answer"><p>Приносить свою еду нельзя, но в нашем кафе большой выбор блюд для детей и взрослых по доступным ценам.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== МОДАЛЬНОЕ ОКНО ПОКУПКИ БИЛЕТА ===== -->
    <div class="modal-overlay" id="ticketModalOverlay">
        <div class="modal ticket-modal">
            <button class="modal-close" onclick="closeTicketModal()">✕</button>

            <!-- Шаг 1: Детали заказа -->
            <div class="ticket-step" id="ticketStep1">
                <div class="ticket-modal-header">
                    <span class="ticket-modal-icon"></span>
                    <h3>Покупка билета</h3>
                    <p>Заполните данные для оформления заказа</p>
                </div>

                <!-- Выбранный тариф -->
                <div class="ticket-selected-plan">
                    <div class="ticket-plan-info">
                        <span class="ticket-plan-name" id="ticketPlanName">—</span>
                        <span class="ticket-plan-duration" id="ticketPlanDuration">—</span>
                    </div>
                    <div class="ticket-plan-price">
                        <span id="ticketPlanPrice">0</span> ₽
                    </div>
                </div>

                <form class="modal-form" id="ticketForm" onsubmit="goToStep2(event)">

                    <!-- ФИО -->
                    <div class="form-group">
                        <label for="ticketName">ФИО родителя / сопровождающего <span class="required">*</span></label>
                        <input type="text" id="ticketName" placeholder="Иванов Иван Иванович" required>
                    </div>

                    <!-- Телефон и Email -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ticketPhone">Телефон <span class="required">*</span></label>
                            <input type="tel" id="ticketPhone" placeholder="+7 (___) ___-__-__" required>
                        </div>
                        <div class="form-group">
                            <label for="ticketEmail">Email <span class="required">*</span></label>
                            <input type="email" id="ticketEmail" placeholder="email@example.com" required>
                        </div>
                    </div>

                    <!-- Дата посещения -->
                    <div class="form-group">
                        <label for="ticketDate">Дата посещения <span class="required">*</span></label>
                        <input type="date" id="ticketDate" required>
                    </div>

                    <!-- Время -->
                    <div class="form-group">
                        <label for="ticketTime">Желаемое время начала <span class="required">*</span></label>
                        <select id="ticketTime" required>
                            <option value="">Выберите время</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                        </select>
                    </div>

                    <!-- Количество детей и возраст -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ticketChildren">Количество детей <span class="required">*</span></label>
                            <div class="number-input">
                                <button type="button" class="number-btn number-minus" onclick="changeCount(-1)">−</button>
                                <input type="number" id="ticketChildren" value="1" min="1" max="15" required readonly>
                                <button type="button" class="number-btn number-plus" onclick="changeCount(1)">+</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="ticketAge">Возраст детей <span class="required">*</span></label>
                            <select id="ticketAge" required>
                                <option value="">Выберите</option>
                                <option value="1-3">1–3 года</option>
                                <option value="3-7">3–7 лет</option>
                                <option value="7-12">7–12 лет</option>
                                <option value="12-14">12–14 лет</option>
                                <option value="mixed">Разный возраст</option>
                            </select>
                        </div>
                    </div>

                    <!-- Доп. услуги -->
                    <div class="form-group">
                        <label>Дополнительные услуги</label>
                        <div class="ticket-extras">
                            <label class="ticket-extra-item">
                                <input type="checkbox" name="extra" value="socks" data-price="150">
                                <span class="ticket-extra-check"></span>
                                <span class="ticket-extra-info">
                                    <span class="ticket-extra-name"> Антискользящие носки</span>
                                    <span class="ticket-extra-price">+150 ₽ / пара</span>
                                </span>
                            </label>
                            <label class="ticket-extra-item">
                                <input type="checkbox" name="extra" value="photo" data-price="300">
                                <span class="ticket-extra-check"></span>
                                <span class="ticket-extra-info">
                                    <span class="ticket-extra-name"> Фотосессия (10 фото)</span>
                                    <span class="ticket-extra-price">+300 ₽</span>
                                </span>
                            </label>
                            <label class="ticket-extra-item">
                                <input type="checkbox" name="extra" value="cafe" data-price="350">
                                <span class="ticket-extra-check"></span>
                                <span class="ticket-extra-info">
                                    <span class="ticket-extra-name"> Комбо-обед (пицца + сок)</span>
                                    <span class="ticket-extra-price">+350 ₽ / чел.</span>
                                </span>
                            </label>
                            <label class="ticket-extra-item">
                                <input type="checkbox" name="extra" value="locker" data-price="100">
                                <span class="ticket-extra-check"></span>
                                <span class="ticket-extra-info">
                                    <span class="ticket-extra-name"> Шкафчик для вещей</span>
                                    <span class="ticket-extra-price">+100 ₽</span>
                                </span>
                            </label>
                        </div>
                    </div>

                  
                    <div class="form-group">
                        <label for="ticketPromo">Промокод</label>
                        <div class="promo-input">
                            <input type="text" id="ticketPromo" placeholder="Введите промокод">
                            <button type="button" class="promo-apply-btn" onclick="applyPromo()">Применить</button>
                        </div>
                        <span class="promo-message" id="promoMessage"></span>
                    </div>

                    
                    <div class="form-group">
                        <label for="ticketComment">Комментарий</label>
                        <textarea id="ticketComment" placeholder="Особые пожелания, аллергии, ограничения по здоровью..." rows="3"></textarea>
                    </div>

                    <div class="ticket-total">
                        <div class="ticket-total-row">
                            <span>Билет (<span id="totalPlanName">—</span>) × <span id="totalCount">1</span></span>
                            <span id="totalBase">0 ₽</span>
                        </div>
                        <div class="ticket-total-row ticket-total-extras" id="totalExtrasRow" style="display:none;">
                            <span>Доп. услуги</span>
                            <span id="totalExtras">0 ₽</span>
                        </div>
                        <div class="ticket-total-row ticket-total-discount" id="totalDiscountRow" style="display:none;">
                            <span>Скидка по промокоду</span>
                            <span id="totalDiscount">-0 ₽</span>
                        </div>
                        <div class="ticket-total-row ticket-total-final">
                            <span>Итого к оплате</span>
                            <span id="totalFinal">0 ₽</span>
                        </div>
                    </div>

                   
                    <label class="ticket-agree">
                        <input type="checkbox" id="ticketAgree" required>
                        <span class="ticket-agree-check"></span>
                        <span>Я согласен с <a href="#" onclick="event.stopPropagation()">правилами посещения</a> и <a href="#" onclick="event.stopPropagation()">политикой конфиденциальности</a></span>
                    </label>

                    <button type="submit" class="btn btn-primary ticket-submit-btn">
                        Перейти к подтверждению →
                    </button>
                </form>
            </div>

            
            <div class="ticket-step" id="ticketStep2" style="display:none;">
                <div class="ticket-modal-header">
                    <span class="ticket-modal-icon"></span>
                    <h3>Подтверждение заказа</h3>
                    <p>Проверьте данные перед отправкой</p>
                </div>

                <div class="ticket-summary">
                    <div class="ticket-summary-section">
                        <h4> Билет</h4>
                        <div class="summary-row">
                            <span>Тариф:</span>
                            <span id="summaryPlan">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Дата:</span>
                            <span id="summaryDate">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Время:</span>
                            <span id="summaryTime">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Длительность:</span>
                            <span id="summaryDuration">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Детей:</span>
                            <span id="summaryChildren">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Возраст:</span>
                            <span id="summaryAge">—</span>
                        </div>
                    </div>

                    <div class="ticket-summary-section">
                        <h4> Данные</h4>
                        <div class="summary-row">
                            <span>ФИО:</span>
                            <span id="summaryName">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Телефон:</span>
                            <span id="summaryPhone">—</span>
                        </div>
                        <div class="summary-row">
                            <span>Email:</span>
                            <span id="summaryEmail">—</span>
                        </div>
                    </div>

                    <div class="ticket-summary-section" id="summaryExtrasSection" style="display:none;">
                        <h4> Доп. услуги</h4>
                        <div id="summaryExtrasList"></div>
                    </div>

                    <div class="ticket-summary-section" id="summaryCommentSection" style="display:none;">
                        <h4> Комментарий</h4>
                        <p id="summaryComment" class="summary-comment">—</p>
                    </div>

                    <div class="ticket-summary-total">
                        <span>Итого:</span>
                        <span id="summaryTotal">0 ₽</span>
                    </div>
                </div>

                <div class="ticket-step2-buttons">
                    <button class="btn btn-secondary" onclick="backToStep1()">← Назад</button>
                    <button class="btn btn-primary" onclick="submitTicket()">Оформить заказ ✓</button>
                </div>
            </div>

            
            <div class="ticket-step" id="ticketStep3" style="display:none;">
                <div class="ticket-success">
                    <div class="ticket-success-icon">🎉</div>
                    <h3>Заказ оформлен!</h3>
                    <p>Номер вашего заказа</p>
                    <div class="ticket-order-number" id="orderNumber">FM-000000</div>
                    <div class="ticket-success-info">
                        <p> Подтверждение отправлено на вашу электронную почту</p>
                        <p> Наш менеджер свяжется с вами в течение 15 минут для подтверждения</p>
                    </div>
                    <div class="ticket-success-details">
                        <div class="success-detail">
                            <span class="success-detail-label">Тариф</span>
                            <span class="success-detail-value" id="successPlan">—</span>
                        </div>
                        <div class="success-detail">
                            <span class="success-detail-label">Дата</span>
                            <span class="success-detail-value" id="successDate">—</span>
                        </div>
                        <div class="success-detail">
                            <span class="success-detail-label">Время</span>
                            <span class="success-detail-value" id="successTime">—</span>
                        </div>
                        <div class="success-detail">
                            <span class="success-detail-label">Сумма</span>
                            <span class="success-detail-value" id="successTotal">—</span>
                        </div>
                    </div>
                    <div class="ticket-success-buttons">
                        <button class="btn btn-primary" onclick="closeTicketModal()">Отлично!</button>
                    </div>
                </div>
            </div>

            
            <div class="ticket-progress">
                <div class="ticket-progress-step active" data-step="1">
                    <span class="progress-dot">1</span>
                    <span class="progress-label">Данные</span>
                </div>
                <div class="ticket-progress-line">
                    <div class="ticket-progress-fill" id="progressFill"></div>
                </div>
                <div class="ticket-progress-step" data-step="2">
                    <span class="progress-dot">2</span>
                    <span class="progress-label">Проверка</span>
                </div>
                <div class="ticket-progress-line">
                    <div class="ticket-progress-fill" id="progressFill2"></div>
                </div>
                <div class="ticket-progress-step" data-step="3">
                    <span class="progress-dot">3</span>
                    <span class="progress-label">Готово</span>
                </div>
            </div>

        </div>
    </div>

    
   <?php require 'components/mobile-menu.php' ?>

    <script src="js/main.js"></script>
</body>
</html>