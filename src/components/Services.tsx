import { services } from '../data/content';
import { cx } from '../lib/utils';
import { ServiceGlyph } from './Icons';
import { Reveal, SectionHeading } from './Reveal';

export default function Services() {
  return (
    <section className="section services" id="services">
      <div className="shell">
        <SectionHeading
          eyebrow="خدمات"
          eyebrowEn="SERVICES"
          title="چه کاری برای برند شما انجام می‌دهم؟"
          lead="از طراحی یک پست تا ساختن زبان بصری کامل برند؛ هر خدمت با شناخت مخاطب و هویت برند شروع می‌شود."
          align="center"
        />

        <div className="services__grid">
          {services.map((service, index) => (
            <Reveal
              as="article"
              className={cx('service', `service--${service.tint}`)}
              delay={(index % 3) * 70}
              key={service.title}
            >
              <span className="service__icon">
                <ServiceGlyph name={service.icon} />
              </span>
              <h3 className="service__title">{service.title}</h3>
              <p className="service__text">{service.text}</p>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
