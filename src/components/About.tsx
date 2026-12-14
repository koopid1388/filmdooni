import { about } from '../data/content';
import { faNum } from '../lib/utils';
import { Reveal, SectionHeading } from './Reveal';

export default function About() {
  return (
    <section className="section about" id="about">
      <div className="shell about__grid">
        <div className="about__copy">
          <SectionHeading
            eyebrow={about.eyebrow}
            eyebrowEn={about.eyebrowEn}
            title={about.title}
            lead={about.paragraphs[0]}
          />
          <div className="about__body">
            {about.paragraphs.slice(1).map((paragraph) => (
              <Reveal as="p" className="about__paragraph" key={paragraph.slice(0, 24)}>
                {paragraph}
              </Reveal>
            ))}
          </div>

          <Reveal className="about__signature">
            <span className="about__signature-mark" aria-hidden="true" />
            <span>
              <strong>حنانه پوربهزاد</strong>
              <small>طراح گرافیک و تدوینگر</small>
            </span>
          </Reveal>
        </div>

        <Reveal className="about__panel" delay={120}>
          <span className="about__orb" aria-hidden="true" />
          <p className="about__panel-label">روش کار من</p>
          <ol className="process">
            {about.process.map((step, index) => (
              <li className="process__item" key={step.title}>
                <span className="process__num">{faNum(index + 1)}</span>
                <div>
                  <h3>{step.title}</h3>
                  <p>{step.text}</p>
                </div>
              </li>
            ))}
          </ol>
        </Reveal>
      </div>
    </section>
  );
}
