import { site } from '../data/content';
import { useScrolled } from '../lib/hooks';
import { cx } from '../lib/utils';
import { Telegram } from './Icons';

export default function ContactOrb() {
  const visible = useScrolled(620);

  return (
    <a
      className={cx('orb', visible && 'is-visible')}
      href={site.telegram}
      target="_blank"
      rel="noopener noreferrer"
      aria-label="گفت‌وگو درباره‌ی پروژه در تلگرام"
      tabIndex={visible ? 0 : -1}
    >
      <Telegram className="orb__icon" />
      <span className="orb__ping" aria-hidden="true" />
    </a>
  );
}
