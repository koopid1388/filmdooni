import { useState } from 'react';
import type { ChangeEvent, FormEvent } from 'react';
import { inquiry, mailLink, site, telegramLink } from '../data/content';
import { ArrowLeft, Mail, Telegram } from './Icons';
import { Reveal, SectionHeading } from './Reveal';

type Fields = { name: string; contact: string; type: string; details: string };
type Errors = Partial<Record<keyof Fields, string>>;

const emptyFields: Fields = { name: '', contact: '', type: '', details: '' };

export default function Contact() {
  const [fields, setFields] = useState<Fields>(emptyFields);
  const [errors, setErrors] = useState<Errors>({});
  const [ready, setReady] = useState(false);

  const update =
    (key: keyof Fields) =>
    (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
      setFields((previous) => ({ ...previous, [key]: event.target.value }));
      setErrors((previous) => ({ ...previous, [key]: undefined }));
      setReady(false);
    };

  const buildMessage = () =>
    [
      'سلام حنانه،',
      `نام: ${fields.name.trim()}`,
      `راه ارتباطی: ${fields.contact.trim()}`,
      `نوع پروژه: ${fields.type}`,
      `توضیحات: ${fields.details.trim()}`,
    ].join('\n');

  const validate = (): Errors => {
    const next: Errors = {};
    if (fields.name.trim().length < 2) next.name = 'نامتان را بنویسید.';
    if (fields.contact.trim().length < 3) next.contact = 'تلگرام، ایمیل یا شماره‌ی تماس را بنویسید.';
    if (!fields.type) next.type = 'نوع پروژه را انتخاب کنید.';
    if (fields.details.trim().length < 10) next.details = 'کمی بیشتر درباره‌ی پروژه توضیح بدهید.';
    return next;
  };

  const onSubmit = (event: FormEvent) => {
    event.preventDefault();
    const nextErrors = validate();
    setErrors(nextErrors);
    if (Object.keys(nextErrors).length) {
      document.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus();
      return;
    }
    window.open(telegramLink(buildMessage()), '_blank', 'noopener,noreferrer');
    setReady(true);
  };

  return (
    <section className="section contact" id="contact">
      <div className="shell">
        <Reveal className="contact__panel">
          <div className="contact__intro">
            <SectionHeading
              eyebrow={inquiry.eyebrow}
              eyebrowEn={inquiry.eyebrowEn}
              title={inquiry.title}
              lead={inquiry.lead}
            />

            <ul className="contact__direct">
              <li>
                <a href={site.telegram} target="_blank" rel="noopener noreferrer">
                  <span className="contact__icon contact__icon--mint">
                    <Telegram />
                  </span>
                  <span>
                    <small>تلگرام</small>
                    <b>{site.telegramHandle}</b>
                  </span>
                </a>
              </li>
              <li>
                <a href={`mailto:${site.email}`}>
                  <span className="contact__icon contact__icon--peach">
                    <Mail />
                  </span>
                  <span>
                    <small>ایمیل</small>
                    <b dir="ltr">{site.email}</b>
                  </span>
                </a>
              </li>
            </ul>

            <p className="contact__hint">پاسخ‌دهی در تلگرام سریع‌تر است.</p>
          </div>

          <form className="inquiry" onSubmit={onSubmit} noValidate>
            <div className="inquiry__field inquiry__field--peach">
              <label htmlFor="inquiry-name">نام</label>
              <input
                id="inquiry-name"
                name="name"
                type="text"
                autoComplete="name"
                placeholder="نام و نام خانوادگی"
                value={fields.name}
                onChange={update('name')}
                aria-invalid={Boolean(errors.name)}
                aria-describedby={errors.name ? 'inquiry-name-error' : undefined}
              />
              {errors.name ? (
                <p className="inquiry__error" id="inquiry-name-error">
                  {errors.name}
                </p>
              ) : null}
            </div>

            <div className="inquiry__field inquiry__field--lavender">
              <label htmlFor="inquiry-contact">راه ارتباطی</label>
              <input
                id="inquiry-contact"
                name="contact"
                type="text"
                dir="auto"
                placeholder="آیدی تلگرام، ایمیل یا شماره تماس"
                value={fields.contact}
                onChange={update('contact')}
                aria-invalid={Boolean(errors.contact)}
                aria-describedby={errors.contact ? 'inquiry-contact-error' : undefined}
              />
              {errors.contact ? (
                <p className="inquiry__error" id="inquiry-contact-error">
                  {errors.contact}
                </p>
              ) : null}
            </div>

            <div className="inquiry__field inquiry__field--mint">
              <label htmlFor="inquiry-type">نوع پروژه</label>
              <div className="inquiry__select">
                <select
                  id="inquiry-type"
                  name="type"
                  value={fields.type}
                  onChange={update('type')}
                  aria-invalid={Boolean(errors.type)}
                  aria-describedby={errors.type ? 'inquiry-type-error' : undefined}
                >
                  <option value="">انتخاب کنید…</option>
                  {inquiry.projectTypes.map((type) => (
                    <option value={type} key={type}>
                      {type}
                    </option>
                  ))}
                </select>
              </div>
              {errors.type ? (
                <p className="inquiry__error" id="inquiry-type-error">
                  {errors.type}
                </p>
              ) : null}
            </div>

            <div className="inquiry__field inquiry__field--butter">
              <label htmlFor="inquiry-details">توضیحات پروژه</label>
              <textarea
                id="inquiry-details"
                name="details"
                rows={4}
                placeholder="کمی درباره‌ی برند، مخاطب و چیزی که نیاز دارید بنویسید."
                value={fields.details}
                onChange={update('details')}
                aria-invalid={Boolean(errors.details)}
                aria-describedby={errors.details ? 'inquiry-details-error' : undefined}
              />
              {errors.details ? (
                <p className="inquiry__error" id="inquiry-details-error">
                  {errors.details}
                </p>
              ) : null}
            </div>

            <button className="btn btn--primary btn--block" type="submit">
              {inquiry.cta}
              <ArrowLeft className="btn__icon" />
            </button>

            <p className="inquiry__note">{inquiry.formNote}</p>

            <a
              className="inquiry__alt"
              href={mailLink(
                `درخواست پروژه${fields.name.trim() ? ` — ${fields.name.trim()}` : ''}`,
                buildMessage(),
              )}
            >
              <Mail />
              یا همین درخواست را با ایمیل بفرستید
            </a>

            {ready ? (
              <div className="inquiry__ready" role="status">
                <strong>پیام آماده شد.</strong>
                <p>
                  پنجره‌ی تلگرام باز شد؛ اگر باز نشد، از دکمه‌ی زیر دوباره تلاش کنید یا درخواست را با ایمیل
                  بفرستید.
                </p>
                <div className="inquiry__ready-actions">
                  <a
                    className="btn btn--soft btn--sm"
                    href={telegramLink(buildMessage())}
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    باز کردن تلگرام
                    <Telegram className="btn__icon" />
                  </a>
                  <a
                    className="btn btn--soft btn--sm"
                    href={mailLink('درخواست پروژه', buildMessage())}
                  >
                    ارسال با ایمیل
                    <Mail className="btn__icon" />
                  </a>
                </div>
              </div>
            ) : null}
          </form>
        </Reveal>
      </div>
    </section>
  );
}
