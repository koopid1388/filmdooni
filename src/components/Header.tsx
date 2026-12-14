import { useEffect, useState } from 'react';
import { nav, site, telegramLink } from '../data/content';
import { useScrollLock, useScrolled } from '../lib/hooks';
import { cx } from '../lib/utils';
import { ArrowLeft, Mail, Telegram } from './Icons';

type HeaderProps = { active: string };

export default function Header({ active }: HeaderProps) {
  const [open, setOpen] = useState(false);
  const scrolled = useScrolled(14);
  useScrollLock(open);

  useEffect(() => {
    if (!open) return;
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') setOpen(false);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [open]);

  return (
    <header className={cx('site-header', scrolled && 'is-scrolled', open && 'is-open')}>
      <div className="shell header__inner">
        <a className="brand" href="#home" aria-label={`${site.name} — خانه`}>
          <span className="brand__mark" aria-hidden="true">
            <span className="brand__petal brand__petal--a" />
            <span className="brand__petal brand__petal--b" />
            <span className="brand__pearl" />
          </span>
          <span className="brand__text">
            <strong>{site.name}</strong>
            <small>GRAPHIC DESIGNER</small>
          </span>
        </a>

        <nav className="nav" aria-label="ناوبری اصلی">
          <ul>
            {nav.map((item) => (
              <li key={item.id}>
                <a
                  href={`#${item.id}`}
                  className={cx(active === item.id && 'is-active')}
                  aria-current={active === item.id ? 'true' : undefined}
                >
                  {item.label}
                </a>
              </li>
            ))}
          </ul>
        </nav>

        <div className="header__actions">
          <a className="btn btn--primary btn--sm header__cta" href="#contact">
            شروع یک پروژه
            <ArrowLeft className="btn__icon" />
          </a>
          <button
            type="button"
            className="burger"
            aria-expanded={open}
            aria-controls="mobile-menu"
            aria-label={open ? 'بستن منو' : 'باز کردن منو'}
            onClick={() => setOpen((value) => !value)}
          >
            <span />
            <span />
            <span />
          </button>
        </div>
      </div>

      {open ? (
        <div className="mobile-menu" id="mobile-menu">
          <nav aria-label="ناوبری موبایل">
            <ul>
              {nav.map((item, index) => (
                <li key={item.id} style={{ animationDelay: `${index * 45}ms` }}>
                  <a
                    href={`#${item.id}`}
                    className={cx(active === item.id && 'is-active')}
                    onClick={() => setOpen(false)}
                  >
                    <span>{item.label}</span>
                    <ArrowLeft className="mobile-menu__arrow" />
                  </a>
                </li>
              ))}
            </ul>
          </nav>
          <div className="mobile-menu__foot">
            <a
              className="btn btn--primary btn--block"
              href={telegramLink('سلام، از پورتفولیوتان دیده‌ام و می‌خواهم درباره‌ی یک پروژه صحبت کنیم.')}
              target="_blank"
              rel="noopener noreferrer"
            >
              شروع یک پروژه
              <ArrowLeft className="btn__icon" />
            </a>
            <div className="mobile-menu__contacts">
              <a href={site.telegram} target="_blank" rel="noopener noreferrer">
                <Telegram /> {site.telegramHandle}
              </a>
              <a href={`mailto:${site.email}`}>
                <Mail /> {site.email}
              </a>
            </div>
          </div>
        </div>
      ) : null}
    </header>
  );
}
