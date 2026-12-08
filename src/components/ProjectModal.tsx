import { useCallback, useEffect, useRef, useState } from 'react';
import { telegramLink } from '../data/content';
import type { Project } from '../data/projects';
import { useScrollLock } from '../lib/hooks';
import { cx, faNum } from '../lib/utils';
import {
  ArrowLeft,
  ArrowRight,
  ChevronLeft,
  ChevronRight,
  Close,
  Expand,
  Telegram,
} from './Icons';

type ProjectModalProps = {
  items: Project[];
  index: number;
  onIndexChange: (index: number) => void;
  onClose: () => void;
};

export default function ProjectModal({ items, index, onIndexChange, onClose }: ProjectModalProps) {
  const project = items[index];
  const [slide, setSlide] = useState(0);
  const [zoom, setZoom] = useState(false);
  const panelRef = useRef<HTMLDivElement>(null);
  const closeRef = useRef<HTMLButtonElement>(null);
  const touchStart = useRef<number | null>(null);

  const total = project.slides.length;
  const current = project.slides[Math.min(slide, total - 1)];
  const previousProject = index > 0 ? items[index - 1] : null;
  const nextProject = index < items.length - 1 ? items[index + 1] : null;

  useScrollLock(true);

  useEffect(() => {
    setSlide(0);
    setZoom(false);
  }, [project.id]);

  useEffect(() => {
    const previouslyFocused = document.activeElement as HTMLElement | null;
    closeRef.current?.focus();
    return () => previouslyFocused?.focus();
  }, [project.id]);

  const goToSlide = useCallback(
    (next: number) => setSlide(Math.max(0, Math.min(total - 1, next))),
    [total],
  );

  useEffect(() => {
    const trapFocus = (event: KeyboardEvent) => {
      const panel = panelRef.current;
      if (!panel) return;
      const nodes = panel.querySelectorAll<HTMLElement>(
        'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])',
      );
      const focusable = Array.from(nodes).filter((node) => node.offsetParent !== null);
      if (!focusable.length) return;
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    };

    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        if (zoom) setZoom(false);
        else onClose();
        return;
      }
      if (event.key === 'ArrowLeft') goToSlide(slide + 1);
      if (event.key === 'ArrowRight') goToSlide(slide - 1);
      if (event.key === 'Tab') trapFocus(event);
    };

    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [goToSlide, onClose, slide, zoom]);

  const onTouchStart = (event: React.TouchEvent) => {
    touchStart.current = event.touches[0]?.clientX ?? null;
  };

  const onTouchEnd = (event: React.TouchEvent) => {
    if (touchStart.current === null) return;
    const delta = (event.changedTouches[0]?.clientX ?? 0) - touchStart.current;
    if (Math.abs(delta) > 45) goToSlide(delta > 0 ? slide + 1 : slide - 1);
    touchStart.current = null;
  };

  return (
    <div className="pmodal" role="dialog" aria-modal="true" aria-labelledby="pmodal-title">
      <div className="pmodal__scrim" onClick={onClose} />

      <div className="pmodal__panel" ref={panelRef}>
        <button
          type="button"
          className="icon-btn pmodal__close"
          onClick={onClose}
          aria-label="بستن جزئیات پروژه"
          ref={closeRef}
        >
          <Close />
        </button>

        <div className="viewer">
          <div
            className="viewer__frame"
            onTouchStart={onTouchStart}
            onTouchEnd={onTouchEnd}
          >
            <img
              key={current.src}
              className="viewer__image"
              src={current.src}
              alt={`${project.title} — ${project.caption}، اسلاید ${faNum(slide + 1)}`}
              width={current.w}
              height={current.h}
            />
            <button
              type="button"
              className="viewer__zoom"
              onClick={() => setZoom(true)}
              aria-label="بزرگ‌نمایی تصویر"
            >
              <Expand />
            </button>

            {total > 1 ? (
              <>
                <button
                  type="button"
                  className="viewer__arrow viewer__arrow--next"
                  onClick={() => goToSlide(slide + 1)}
                  disabled={slide === total - 1}
                  aria-label="اسلاید بعدی"
                >
                  <ChevronLeft />
                </button>
                <button
                  type="button"
                  className="viewer__arrow viewer__arrow--prev"
                  onClick={() => goToSlide(slide - 1)}
                  disabled={slide === 0}
                  aria-label="اسلاید قبلی"
                >
                  <ChevronRight />
                </button>
                <span className="viewer__counter">
                  {faNum(slide + 1)} از {faNum(total)}
                </span>
              </>
            ) : null}
          </div>

          {total > 1 ? (
            <ul className="viewer__thumbs" aria-label="اسلایدهای پروژه">
              {project.slides.map((item, thumbIndex) => (
                <li key={item.src}>
                  <button
                    type="button"
                    className={cx('viewer__thumb', thumbIndex === slide && 'is-active')}
                    onClick={() => goToSlide(thumbIndex)}
                    aria-label={`نمایش اسلاید ${faNum(thumbIndex + 1)}`}
                    aria-current={thumbIndex === slide ? 'true' : undefined}
                  >
                    <img src={item.src} alt="" width={item.w} height={item.h} loading="lazy" />
                  </button>
                </li>
              ))}
            </ul>
          ) : null}
        </div>

        <div className="pdetails">
          <span className="tag">{project.categoryLabel}</span>
          <h2 className="pdetails__title" id="pmodal-title">
            {project.title}
          </h2>
          <p className="pdetails__caption">{project.caption}</p>

          {project.details.length ? (
            <dl className="pdetails__list">
              {project.details.map(([term, value]) => (
                <div key={`${term}-${value}`}>
                  <dt>{term}</dt>
                  <dd>{value}</dd>
                </div>
              ))}
            </dl>
          ) : null}

          <div className="pdetails__cta">
            <p>پروژه‌ای مشابه این در ذهن دارید؟</p>
            <a
              className="btn btn--primary btn--block"
              href={telegramLink(
                `سلام حنانه، پروژه‌ی «${project.title}» را در پورتفولیو دیدم و می‌خواهم پروژه‌ای مشابه آن داشته باشم.`,
              )}
              target="_blank"
              rel="noopener noreferrer"
            >
              گفت‌وگو در تلگرام
              <Telegram className="btn__icon" />
            </a>
          </div>

          <div className="pdetails__nav">
            <button
              type="button"
              className="pnav"
              onClick={() => previousProject && onIndexChange(index - 1)}
              disabled={!previousProject}
            >
              <ArrowRight className="pnav__icon" />
              <span>
                <small>پروژه‌ی قبلی</small>
                <strong>{previousProject ? previousProject.title : '—'}</strong>
              </span>
            </button>
            <button
              type="button"
              className="pnav pnav--next"
              onClick={() => nextProject && onIndexChange(index + 1)}
              disabled={!nextProject}
            >
              <span>
                <small>پروژه‌ی بعدی</small>
                <strong>{nextProject ? nextProject.title : '—'}</strong>
              </span>
              <ArrowLeft className="pnav__icon" />
            </button>
          </div>
        </div>
      </div>

      {zoom ? (
        <div
          className="lightbox"
          role="dialog"
          aria-modal="true"
          aria-label={`بزرگ‌نمایی ${project.title}`}
          onClick={(event) => {
            if (event.target === event.currentTarget) setZoom(false);
          }}
        >
          <div className="lightbox__top">
            <span className="lightbox__counter">
              {faNum(slide + 1)} از {faNum(total)}
            </span>
            <button
              type="button"
              className="icon-btn icon-btn--light"
              onClick={() => setZoom(false)}
              aria-label="بستن بزرگ‌نمایی"
            >
              <Close />
            </button>
          </div>
          <figure className="lightbox__figure">
            <img src={current.src} alt={`${project.title} — ${project.caption}`} />
            <figcaption>
              {project.title} · {project.caption}
            </figcaption>
          </figure>
          {total > 1 ? (
            <>
              <button
                type="button"
                className="lightbox__arrow lightbox__arrow--next"
                onClick={() => goToSlide(slide + 1)}
                disabled={slide === total - 1}
                aria-label="اسلاید بعدی"
              >
                <ChevronLeft />
              </button>
              <button
                type="button"
                className="lightbox__arrow lightbox__arrow--prev"
                onClick={() => goToSlide(slide - 1)}
                disabled={slide === 0}
                aria-label="اسلاید قبلی"
              >
                <ChevronRight />
              </button>
            </>
          ) : null}
        </div>
      ) : null}
    </div>
  );
}
