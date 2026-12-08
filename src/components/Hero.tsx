import { useEffect, useRef } from 'react';
import { hero } from '../data/content';
import { projects } from '../data/projects';
import { faNum } from '../lib/utils';
import { ArrowLeft, Sparkle, Telegram } from './Icons';

const pick = (id: string) => projects.find((project) => project.id === id) ?? projects[0];

const storyWork = pick('story-05');
const bannerWork = pick('banner-01');
const cardWork = pick('card-03');

export default function Hero() {
  const stageRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const stage = stageRef.current;
    if (!stage) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    const coarse = window.matchMedia('(pointer: coarse)');
    if (reduce.matches || coarse.matches) return;

    const onMove = (event: PointerEvent) => {
      const rect = stage.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - 0.5;
      const y = (event.clientY - rect.top) / rect.height - 0.5;
      stage.style.setProperty('--px', x.toFixed(3));
      stage.style.setProperty('--py', y.toFixed(3));
    };
    const reset = () => {
      stage.style.setProperty('--px', '0');
      stage.style.setProperty('--py', '0');
    };

    stage.addEventListener('pointermove', onMove);
    stage.addEventListener('pointerleave', reset);
    return () => {
      stage.removeEventListener('pointermove', onMove);
      stage.removeEventListener('pointerleave', reset);
    };
  }, []);

  return (
    <section className="hero" id="home">
      <div className="shell hero__grid">
        <div className="hero__copy">
          <p className="hero__badge">
            <span className="hero__badge-dot" aria-hidden="true" />
            {hero.badge}
          </p>

          <h1 className="hero__title">
            <span className="hero__line">{hero.titleLead}</span>
            <span className="hero__line">
              {hero.titleMiddle}{' '}
              <span className="hero__accent">
                <span className="hero__accent-text">{hero.titleAccent}</span>
              </span>
            </span>
          </h1>

          <p className="hero__lead">{hero.lead}</p>

          <div className="hero__actions">
            <a className="btn btn--primary" href="#work">
              {hero.primaryCta}
              <ArrowLeft className="btn__icon" />
            </a>
            <a className="btn btn--soft" href="#contact">
              {hero.secondaryCta}
              <Telegram className="btn__icon" />
            </a>
          </div>

          <dl className="hero__stats">
            {hero.stats.map((stat) => (
              <div className="hero__stat" key={stat.label}>
                <dt>{stat.label}</dt>
                <dd>{stat.value}</dd>
              </div>
            ))}
          </dl>
        </div>

        <div
          className="hero__stage"
          ref={stageRef}
          role="group"
          aria-label="ترکیب‌بندی تصویری از نمونه‌کارهای حنانه پوربهزاد"
        >
          <div className="stage__parallax">
          <span className="stage__wash" aria-hidden="true" />
          <span className="stage__orbit" aria-hidden="true">
            <span className="stage__orbit-dot" />
          </span>

          <img
            className="stage__character"
            src="/hero-character.webp"
            alt="تصویرسازی شخصیت حنانه پوربهزاد پشت لپ‌تاپ"
            width={620}
            height={884}
          />

          <figure className="stage__card stage__card--story">
            <img
              src={storyWork.slides[0].src}
              alt={`${storyWork.title} — ${storyWork.caption}`}
              width={storyWork.slides[0].w}
              height={storyWork.slides[0].h}
              loading="eager"
            />
          </figure>

          <figure className="stage__card stage__card--banner">
            <img
              src={bannerWork.slides[0].src}
              alt={`${bannerWork.title} — ${bannerWork.caption}`}
              width={bannerWork.slides[0].w}
              height={bannerWork.slides[0].h}
            />
          </figure>

          <figure className="stage__card stage__card--square">
            <img
              src={cardWork.slides[0].src}
              alt={`${cardWork.title} — ${cardWork.caption}`}
              width={cardWork.slides[0].w}
              height={cardWork.slides[0].h}
            />
          </figure>

          <span className="stage__chip stage__chip--a">
            <Sparkle className="stage__chip-icon" />
            {hero.chips[0]}
          </span>
          <span className="stage__chip stage__chip--b">{hero.chips[1]}</span>
          <span className="stage__chip stage__chip--c">{hero.chips[2]}</span>

          <span className="stage__star stage__star--a" aria-hidden="true">
            ✦
          </span>
          <span className="stage__star stage__star--b" aria-hidden="true">
            ✦
          </span>
          </div>

          <span className="stage__note">
            {faNum(projects.length)} نمونه‌کار واقعی
          </span>
        </div>
      </div>

      <div className="shell">
        <a className="hero__scroll" href="#about">
          <span className="hero__scroll-line" aria-hidden="true" />
          {hero.scrollHint}
        </a>
      </div>
    </section>
  );
}
