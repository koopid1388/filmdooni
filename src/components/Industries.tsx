import { industries, industriesNote, telegramLink } from '../data/content';
import { ArrowLeft } from './Icons';
import { Reveal, SectionHeading } from './Reveal';

export default function Industries() {
  return (
    <section className="section fields" id="industries">
      <div className="shell">
        <SectionHeading
          eyebrow="حوزه‌های همکاری"
          eyebrowEn="INDUSTRIES"
          title="حوزه‌هایی که تجربه‌ی همکاری در آن‌ها دارم"
          lead="هر حوزه، مخاطب و زبان بصری خودش را دارد؛ این فهرست نشان می‌دهد با چه کسب‌وکارهایی کار کرده‌ام."
          align="center"
        />

        <ul className="fields__list">
          {industries.map((industry, index) => (
            <Reveal as="li" className="field" delay={index * 40} key={industry}>
              <span className="field__dot" aria-hidden="true" />
              {industry}
            </Reveal>
          ))}
        </ul>

        <Reveal className="fields__note" delay={120}>
          <div>
            <h3>{industriesNote.title}</h3>
            <p>{industriesNote.text}</p>
          </div>
          <a
            className="btn btn--soft"
            href={telegramLink('سلام، حوزه‌ی کاری من در فهرست پورتفولیو نبود؛ می‌خواهم درباره‌ی پروژه‌ام صحبت کنیم.')}
            target="_blank"
            rel="noopener noreferrer"
          >
            {industriesNote.cta}
            <ArrowLeft className="btn__icon" />
          </a>
        </Reveal>
      </div>
    </section>
  );
}
