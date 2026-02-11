<?php
/**
 * Front Page Template
 *
 * @package BonitoEcoTour
 */

get_header();
?>

    <!-- ========== HERO ========== -->
    <section class="hero" id="hero">
      <div class="hero__bg">
        <img
          src="<?php echo esc_url( bonito_asset( 'banner1.jpg' ) ); ?>"
          alt="Rio cristalino em Bonito"
          class="hero__bg-img"
        />
        <div class="hero__overlay"></div>
      </div>
      <div class="hero__content">
        <span class="hero__badge">🌿 Bonito, Mato Grosso do Sul</span>
        <h1 class="hero__title">
          Descubra as<br />
          <span class="hero__title-accent">Maravilhas</span><br />
          de Bonito
        </h1>
        <p class="hero__subtitle">
          Viva experiências únicas em um dos destinos mais preservados do
          Brasil. Águas cristalinas, fauna exuberante e aventura na natureza.
        </p>
        <div class="hero__actions">
          <a href="#experiencias" class="btn btn--primary">Explorar Passeios</a>
          <a href="#contato" class="btn btn--outline">Fale Conosco</a>
        </div>
        <div class="hero__stats">
          <div class="hero__stat">
            <strong>500+</strong>
            <span>Viajantes felizes</span>
          </div>
          <div class="hero__stat">
            <strong>50+</strong>
            <span>Passeios disponíveis</span>
          </div>
          <div class="hero__stat">
            <strong>15+</strong>
            <span>Anos de experiência</span>
          </div>
        </div>
      </div>
      <div class="hero__scroll">
        <span>Role para descobrir</span>
        <div class="hero__scroll-line"></div>
      </div>
    </section>

    <!-- ========== CATEGORIAS ========== -->
    <section class="categories" id="experiencias">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag">Experiências</span>
          <h2 class="section-title">
            Como Quer <span class="text-accent">Aproveitar?</span>
          </h2>
          <p class="section-desc">
            Escolha sua aventura e mergulhe nas belezas naturais de Bonito
          </p>
        </div>
        <div class="categories__grid">
          <a href="#passeios" class="category-card reveal" data-delay="0">
            <div class="category-card__img-wrap">
              <img
                src="<?php echo esc_url( bonito_asset( 'flutuacao.jpg' ) ); ?>"
                alt="Flutuação em rio cristalino"
                class="category-card__img"
              />
            </div>
            <div class="category-card__content">
              <div class="category-card__icon">🤿</div>
              <h3 class="category-card__title">Flutuação</h3>
              <p class="category-card__desc">
                Rios de águas cristalinas com visibilidade de até 60 metros
              </p>
              <span class="category-card__link">Explorar →</span>
            </div>
          </a>

          <a href="#passeios" class="category-card reveal" data-delay="1">
            <div class="category-card__img-wrap">
              <img
                src="<?php echo esc_url( bonito_asset( 'cachoeira.jpg' ) ); ?>"
                alt="Cachoeira na floresta"
                class="category-card__img"
              />
            </div>
            <div class="category-card__content">
              <div class="category-card__icon">💦</div>
              <h3 class="category-card__title">Cachoeiras</h3>
              <p class="category-card__desc">
                Quedas d'água espetaculares cercadas pela mata preservada
              </p>
              <span class="category-card__link">Explorar →</span>
            </div>
          </a>

          <a href="#passeios" class="category-card reveal" data-delay="2">
            <div class="category-card__img-wrap">
              <img
                src="<?php echo esc_url( bonito_asset( 'gruta.jpg' ) ); ?>"
                alt="Gruta do Lago Azul"
                class="category-card__img"
              />
            </div>
            <div class="category-card__content">
              <div class="category-card__icon">🏔️</div>
              <h3 class="category-card__title">Grutas</h3>
              <p class="category-card__desc">
                Cavernas milenares com formações rochosas surpreendentes
              </p>
              <span class="category-card__link">Explorar →</span>
            </div>
          </a>

          <a href="#passeios" class="category-card reveal" data-delay="3">
            <div class="category-card__img-wrap">
              <img
                src="https://images.unsplash.com/photo-1606567595334-d39972c85dbe?q=80&w=600&auto=format&fit=crop"
                alt="Safari no Pantanal"
                class="category-card__img"
              />
            </div>
            <div class="category-card__content">
              <div class="category-card__icon">🦜</div>
              <h3 class="category-card__title">Pantanal</h3>
              <p class="category-card__desc">
                Safaris e observação de fauna selvagem no maior bioma do mundo
              </p>
              <span class="category-card__link">Explorar →</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- ========== PASSEIOS DESTAQUE ========== -->
    <section class="tours" id="passeios">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag">Passeios em Destaque</span>
          <h2 class="section-title">
            Experiências <span class="text-accent">Imperdíveis</span>
          </h2>
          <p class="section-desc">
            Selecionadas especialmente para você viver a magia de Bonito
          </p>
        </div>
        <div class="tours__grid">
          <div class="tour-card reveal" data-delay="0">
            <div class="tour-card__img-wrap">
              <img
                src="<?php echo esc_url( bonito_asset( 'flutuacao2.jpg' ) ); ?>"
                alt="Rio da Prata"
                class="tour-card__img"
              />
              <span class="tour-card__badge">⭐ Mais Popular</span>
            </div>
            <div class="tour-card__body">
              <h3 class="tour-card__title">Flutuação no Rio da Prata</h3>
              <p class="tour-card__desc">
                Mergulhe em águas cristalinas e observe peixes dourados,
                piraputangas e cardumes em uma trilha aquática de 2km.
              </p>
              <div class="tour-card__meta">
                <span>⏱ 3-4 horas</span>
                <span>👥 Todos os níveis</span>
              </div>
              <div class="tour-card__footer">
                <div class="tour-card__price">
                  <small>a partir de</small>
                  <strong>R$ 350</strong>
                </div>
                <a href="#contato" class="btn btn--small btn--primary">Reservar</a>
              </div>
            </div>
          </div>

          <div class="tour-card reveal" data-delay="1">
            <div class="tour-card__img-wrap">
              <img
                src="<?php echo esc_url( bonito_asset( 'gruta.jpg' ) ); ?>"
                alt="Gruta do Lago Azul"
                class="tour-card__img"
              />
              <span class="tour-card__badge tour-card__badge--green">🏔️ Imperdível</span>
            </div>
            <div class="tour-card__body">
              <h3 class="tour-card__title">Gruta do Lago Azul</h3>
              <p class="tour-card__desc">
                Uma caverna pré-histórica com um lago de azul hipnótico. Um dos
                cartões postais mais famosos de Bonito.
              </p>
              <div class="tour-card__meta">
                <span>⏱ 2-3 horas</span>
                <span>👥 Todos os níveis</span>
              </div>
              <div class="tour-card__footer">
                <div class="tour-card__price">
                  <small>a partir de</small>
                  <strong>R$ 180</strong>
                </div>
                <a href="#contato" class="btn btn--small btn--primary">Reservar</a>
              </div>
            </div>
          </div>

          <div class="tour-card reveal" data-delay="2">
            <div class="tour-card__img-wrap">
              <img
                src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?q=80&w=500&auto=format&fit=crop"
                alt="Boca da Onça"
                class="tour-card__img"
              />
              <span class="tour-card__badge tour-card__badge--amber">💦 Aventura</span>
            </div>
            <div class="tour-card__body">
              <h3 class="tour-card__title">Trilha Boca da Onça</h3>
              <p class="tour-card__desc">
                A maior cachoeira do estado com 156m de queda! Trilha ecológica
                com 8 cachoeiras ao longo do percurso.
              </p>
              <div class="tour-card__meta">
                <span>⏱ 5-6 horas</span>
                <span>👥 Moderado</span>
              </div>
              <div class="tour-card__footer">
                <div class="tour-card__price">
                  <small>a partir de</small>
                  <strong>R$ 420</strong>
                </div>
                <a href="#contato" class="btn btn--small btn--primary">Reservar</a>
              </div>
            </div>
          </div>

          <div class="tour-card reveal" data-delay="3">
            <div class="tour-card__img-wrap">
              <img
                src="https://images.unsplash.com/photo-1606567595334-d39972c85dbe?q=80&w=500&auto=format&fit=crop"
                alt="Safari Pantanal"
                class="tour-card__img"
              />
              <span class="tour-card__badge tour-card__badge--teal">🦜 Exclusivo</span>
            </div>
            <div class="tour-card__body">
              <h3 class="tour-card__title">Safari Fotográfico — Pantanal</h3>
              <p class="tour-card__desc">
                Expedição de 2 dias pelo Pantanal sul-mato-grossense. Onças,
                araras, jacarés e paisagens inesquecíveis.
              </p>
              <div class="tour-card__meta">
                <span>⏱ 2 dias</span>
                <span>👥 Moderado</span>
              </div>
              <div class="tour-card__footer">
                <div class="tour-card__price">
                  <small>a partir de</small>
                  <strong>R$ 1.200</strong>
                </div>
                <a href="#contato" class="btn btn--small btn--primary">Reservar</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== SOBRE BONITO ========== -->
    <section class="about" id="sobre">
      <div class="about__bg">
        <img
          src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1920&auto=format&fit=crop"
          alt="Paisagem de Bonito MS"
          class="about__bg-img"
        />
        <div class="about__bg-overlay"></div>
      </div>
      <div class="container about__inner">
        <div class="about__content reveal">
          <span class="section-tag section-tag--light">Sobre o Destino</span>
          <h2 class="about__title">
            Bonito é um Paraíso <span class="text-accent-light">Ecológico</span>
          </h2>
          <p class="about__text">
            Localizado no coração do Mato Grosso do Sul, Bonito é referência
            mundial em ecoturismo sustentável. Com rios de águas cristalinas,
            cavernas milenares e uma biodiversidade impressionante, cada passeio
            é uma experiência transformadora.
          </p>
          <p class="about__text">
            Nosso compromisso é oferecer vivências autênticas na natureza, com
            segurança, conforto e respeito ao meio ambiente. São mais de 15 anos
            conectando pessoas às maravilhas naturais de Bonito e região.
          </p>
          <div class="about__features">
            <div class="about__feature">
              <span class="about__feature-icon">🌱</span>
              <div>
                <strong>Turismo Sustentável</strong>
                <p>Comprometidos com a preservação ambiental</p>
              </div>
            </div>
            <div class="about__feature">
              <span class="about__feature-icon">🛡️</span>
              <div>
                <strong>Segurança Total</strong>
                <p>Guias certificados e equipamentos de qualidade</p>
              </div>
            </div>
            <div class="about__feature">
              <span class="about__feature-icon">🗓️</span>
              <div>
                <strong>Roteiros Personalizados</strong>
                <p>Planejamos sua viagem sob medida</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== FAQ ========== -->
    <section class="faq" id="faq">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag">Perguntas Frequentes</span>
          <h2 class="section-title">
            Tire Suas <span class="text-accent">Dúvidas</span>
          </h2>
        </div>
        <div class="faq__list">
          <div class="faq__item reveal" data-delay="0">
            <button class="faq__question" aria-expanded="false">
              <span>Qual a melhor época para visitar Bonito?</span>
              <svg class="faq__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div class="faq__answer">
              <p>
                Bonito pode ser visitado durante o ano todo! De dezembro a março
                é a época de chuvas, com rios mais cheios e cachoeiras mais
                volumosas. De junho a setembro, o clima é mais seco e as águas
                ficam ainda mais cristalinas — ideal para flutuação. Cada
                estação tem seu charme único.
              </p>
            </div>
          </div>

          <div class="faq__item reveal" data-delay="1">
            <button class="faq__question" aria-expanded="false">
              <span>É necessário saber nadar para fazer flutuação?</span>
              <svg class="faq__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div class="faq__answer">
              <p>
                Não! Os passeios de flutuação são feitos com colete salva-vidas
                e roupa de neoprene, que proporcionam flutuabilidade natural.
                Basta flutuar relaxado e aproveitar a paisagem subaquática.
                Nossos guias estão sempre presentes para garantir sua segurança.
              </p>
            </div>
          </div>

          <div class="faq__item reveal" data-delay="2">
            <button class="faq__question" aria-expanded="false">
              <span>Os passeios têm limite de idade?</span>
              <svg class="faq__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div class="faq__answer">
              <p>
                Cada passeio tem suas próprias regras. A maioria aceita crianças
                a partir de 5 ou 6 anos. Passeios como a Gruta do Lago Azul são
                acessíveis para todas as idades. Trilhas mais longas podem ter
                restrições. Entre em contato e montamos o roteiro ideal para sua
                família!
              </p>
            </div>
          </div>

          <div class="faq__item reveal" data-delay="3">
            <button class="faq__question" aria-expanded="false">
              <span>Como funciona o agendamento dos passeios?</span>
              <svg class="faq__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div class="faq__answer">
              <p>
                Em Bonito, todos os passeios são agendados por meio de voucher
                único, controlado pelo sistema municipal de turismo. Ao entrar
                em contato conosco, verificamos disponibilidade e realizamos a
                reserva para garantir sua vaga. Recomendamos agendar com
                antecedência, especialmente em alta temporada.
              </p>
            </div>
          </div>

          <div class="faq__item reveal" data-delay="4">
            <button class="faq__question" aria-expanded="false">
              <span>O que está incluído nos passeios?</span>
              <svg class="faq__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div class="faq__answer">
              <p>
                Nossos passeios incluem transporte de ida e volta (quando
                aplicável), guia credenciado, equipamentos necessários (colete,
                neoprene, snorkel para flutuação), seguro e ingresso ao
                atrativo. Alimentação pode ou não estar inclusa — consulte
                detalhes de cada passeio.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== DEPOIMENTOS ========== -->
    <section class="testimonials" id="depoimentos">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-tag">Depoimentos</span>
          <h2 class="section-title">
            O Que Nossos Clientes <span class="text-accent">Dizem</span>
          </h2>
          <p class="section-desc">
            Experiências reais de quem já viveu a magia de Bonito
          </p>
        </div>
        <div class="testimonials__grid">
          <div class="testimonial-card reveal" data-delay="0">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">
              "Experiência incrível! A flutuação no Rio da Prata foi mágica.
              Águas cristalinas e peixes coloridos. A Bonito Eco Tour organizou
              tudo perfeitamente."
            </p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">MC</div>
              <div>
                <strong>Maria Clara</strong>
                <span>São Paulo, SP</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card reveal" data-delay="1">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">
              "O safari no Pantanal superou todas as expectativas. Vimos onças,
              jacarés e uma diversidade incrível de aves. Guias muito
              preparados!"
            </p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">RS</div>
              <div>
                <strong>Rafael Silva</strong>
                <span>Curitiba, PR</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card reveal" data-delay="2">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">
              "A Gruta do Lago Azul é simplesmente espetacular! O atendimento da
              equipe foi excepcional do início ao fim da viagem. Voltaremos com
              certeza!"
            </p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">AL</div>
              <div>
                <strong>Ana Luíza</strong>
                <span>Belo Horizonte, MG</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="cta" id="contato">
      <div class="cta__bg">
        <img
          src="<?php echo esc_url( bonito_asset( 'flutuacao2.jpg' ) ); ?>"
          alt="Natureza de Bonito"
          class="cta__bg-img"
        />
        <div class="cta__overlay"></div>
      </div>
      <div class="container cta__inner">
        <div class="cta__content reveal">
          <h2 class="cta__title">
            Pronto para Sua <span class="text-accent-light">Aventura?</span>
          </h2>
          <p class="cta__text">
            Entre em contato conosco e monte seu roteiro personalizado para
            descobrir as maravilhas de Bonito
          </p>
          <div class="cta__buttons">
            <a
              href="https://wa.me/5500000000000"
              class="btn btn--whatsapp"
              target="_blank"
              rel="noopener"
            >
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
              </svg>
              WhatsApp
            </a>
            <a href="tel:+5500000000000" class="btn btn--outline btn--outline-light">📞 Ligar Agora</a>
          </div>
        </div>
      </div>
    </section>

<?php get_footer(); ?>
