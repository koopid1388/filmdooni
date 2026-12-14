import { footer, nav, site } from '../data/content';
import { Mail, Telegram } from './Icons';

export default function Footer() {
  return (
    <footer className="site-footer">
      <div className="shell footer__inner">
        <div className="footer__brand">
          <span className="footer__mark" aria-hidden="true" />
          <div>
            <strong>{site.name}</strong>
            <p>{footer.tagline}</p>
          </div>
        </div>

        <nav className="footer__nav" aria-label="ناوبری پایین صفحه">
          {nav.map((item) => (
            <a href={`#${item.id}`} key={item.id}>
              {item.label}
            </a>
          ))}
        </nav>

        <div className="footer__contacts">
          <a href={site.telegram} target="_blank" rel="noopener noreferrer">
            <Telegram />
            {site.telegramHandle}
          </a>
          <a href={`mailto:${site.email}`}>
            <Mail />
            {site.email}
          </a>
        </div>
      </div>

      <div className="shell footer__bottom">
        <span dir="ltr">{footer.copyright}</span>
        <a className="footer__top" href="#home">
          بازگشت به بالا
          <span aria-hidden="true">↑</span>
        </a>
      </div>
    </footer>
  );
}
