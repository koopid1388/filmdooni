import { telegramLink, videoSection } from '../data/content';
import { cx } from '../lib/utils';
import { ArrowLeft, Play } from './Icons';
import { Reveal, SectionHeading } from './Reveal';

export default function VideoShowcase() {
  return (
    <section className="section video" id="video">
      <div className="shell video__grid">
        <div className="video__copy">
          <SectionHeading
            eyebrow={videoSection.eyebrow}
            eyebrowEn={videoSection.eyebrowEn}
            title={videoSection.title}
            lead={videoSection.lead}
          />
          <Reveal className="video__note" delay={80}>
            <p>{videoSection.note}</p>
            <a
              className="btn btn--soft"
              href={telegramLink('سلام حنانه، می‌خواهم نمونه‌ی ویدیویی کارهایتان را ببینم.')}
              target="_blank"
              rel="noopener noreferrer"
            >
              {videoSection.cta}
              <ArrowLeft className="btn__icon" />
            </a>
          </Reveal>
        </div>

        <div className="video__cards">
          {videoSection.items.map((item, index) => (
            <Reveal
              as="article"
              className={cx('vcard', `vcard--${item.tint}`)}
              delay={index * 90}
              key={item.title}
            >
              <div className="vcard__cover">
                <span className="vcard__ring vcard__ring--a" aria-hidden="true" />
                <span className="vcard__ring vcard__ring--b" aria-hidden="true" />
                <span className="vcard__play" aria-hidden="true">
                  <Play />
                </span>
                <span className="vcard__soon">به‌زودی</span>
              </div>
              <div className="vcard__body">
                <h3>{item.title}</h3>
                <p>{item.caption}</p>
              </div>
            </Reveal>
          ))}
        </div>
      </div>
    </section>
  );
}
