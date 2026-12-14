/**
 * All human-written copy lives here so the portfolio can be updated without
 * touching layout code. Wording follows Hananeh's original portfolio.
 */

export const site = {
  name: 'حنانه پوربهزاد',
  nameEn: 'Hananeh Pourbehzad',
  role: 'طراح گرافیک | تولیدکننده محتوای بصری | تدوینگر ویدیو',
  shortRole: 'طراح گرافیک و تدوینگر',
  telegram: 'https://t.me/Its_hanap',
  telegramHandle: '@Its_hanap',
  email: 'hana.pourbehzad@gmail.com',
};

export const telegramLink = (message: string): string =>
  `https://t.me/Its_hanap?text=${encodeURIComponent(message)}`;

export const mailLink = (subject: string, body: string): string =>
  `mailto:${site.email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;

export type NavItem = { id: string; label: string };

export const nav: NavItem[] = [
  { id: 'home', label: 'خانه' },
  { id: 'about', label: 'درباره من' },
  { id: 'services', label: 'خدمات' },
  { id: 'work', label: 'نمونه‌کارها' },
  { id: 'timeline', label: 'مسیر کاری' },
  { id: 'contact', label: 'تماس با من' },
];

export const hero = {
  badge: 'طراح گرافیک · تدوینگر ویدیو',
  titleLead: 'ایده‌های شما،',
  titleMiddle: 'با طراحی من',
  titleAccent: 'جان می‌گیرند.',
  lead:
    'من حنانه پوربهزاد هستم؛ طراح گرافیک و تدوینگر. با ترکیب خلاقیت، شناخت مخاطب و توجه به هویت هر برند، برای کسب‌وکارها تجربه‌های بصری متمایز خلق می‌کنم.',
  primaryCta: 'مشاهده نمونه‌کارها',
  secondaryCta: 'شروع همکاری',
  stats: [
    { value: '۴', label: 'سال طراحی و تدوین' },
    { value: '۶۱', label: 'نمونه‌کار در گالری' },
    { value: '۸', label: 'حوزه‌ی همکاری' },
  ],
  chips: ['فتوشاپ', 'کپ‌کات', 'هویت بصری'],
  scrollHint: 'برای دیدن کارها اسکرول کنید',
};

export const about = {
  eyebrow: 'درباره من',
  eyebrowEn: 'ABOUT',
  title: 'از شناخت مخاطب تا خروجی نهایی',
  paragraphs: [
    'من حنانه پوربهزاد هستم؛ طراح گرافیک و تدوینگر ویدیو. کارم را با تدوین ویدیو برای یک کانال یوتیوب شروع کردم، بعد به طراحی گرافیک رسیدم و امروز پست و استوری، بنر و بیلبورد، کارت ویزیت و ویدیوی تبلیغاتی طراحی می‌کنم.',
    'برای من طراحی از شناخت شروع می‌شود: اول نیاز مخاطب و سبک کارفرما را شناسایی می‌کنم و بعد مسیر طراحی را انتخاب می‌کنم. این‌طور خروجی با هویت برند هماهنگ می‌ماند و پیام درست را به مخاطب می‌رساند.',
    'از سال ۱۴۰۴ به‌عنوان طراح گرافیک در شرکت نوآوران توسعه کسب‌وکار پاژ همکاری می‌کنم و برای کسب‌وکارهای مختلف در حوزه‌های سلامت، زیبایی، تغذیه، تجارت و فناوری کار کرده‌ام.',
  ],
  process: [
    {
      title: 'شناخت مخاطب',
      text: 'مخاطب کیست و چه چیزی برایش مهم است؛ همین نقطه، شروع هر طراحی است.',
    },
    {
      title: 'زبان بصری برند',
      text: 'رنگ، فونت و لحن بصری برند را پیدا می‌کنم تا طراحی از هویت آن جدا نشود.',
    },
    {
      title: 'انتخاب مسیر طراحی',
      text: 'از میان گزینه‌های ممکن، مسیری را انتخاب می‌کنم که پیام را ساده‌تر منتقل کند.',
    },
    {
      title: 'یکپارچگی بصری',
      text: 'اقلام یک کمپین با یک زبان مشترک طراحی می‌شوند تا برند یکدست دیده شود.',
    },
    {
      title: 'تحویل حرفه‌ای',
      text: 'فایل نهایی با ابعاد درست و آماده‌ی انتشار یا چاپ تحویل داده می‌شود.',
    },
  ],
};

export type ServiceIcon =
  | 'graphic'
  | 'social'
  | 'identity'
  | 'logo'
  | 'banner'
  | 'video'
  | 'adVideo'
  | 'card';

export type Service = {
  icon: ServiceIcon;
  title: string;
  text: string;
  tint: 'peach' | 'lavender' | 'mint' | 'butter' | 'blush';
};

export const services: Service[] = [
  {
    icon: 'graphic',
    title: 'طراحی گرافیک',
    text: 'طراحی اقلام گرافیکی مورد نیاز کسب‌وکار، از پست و کاور تا اقلام چاپی؛ با تمرکز بر خوانایی و هماهنگی با هویت برند.',
    tint: 'peach',
  },
  {
    icon: 'social',
    title: 'طراحی پست و استوری',
    text: 'طراحی پست و استوری برای اینستاگرام، با ساختار روایی مناسب هر پیام و فرمت درست برای هر پلتفرم.',
    tint: 'lavender',
  },
  {
    icon: 'identity',
    title: 'طراحی هویت بصری',
    text: 'ساخت زبان بصری یکدست برای برند: رنگ، تایپوگرافی، فرم‌ها و قواعد استفاده در اقلام مختلف.',
    tint: 'mint',
  },
  {
    icon: 'logo',
    title: 'طراحی لوگو',
    text: 'طراحی نشانه‌ای ساده و ماندگار که شخصیت برند را حتی در کوچک‌ترین اندازه هم منتقل کند.',
    tint: 'butter',
  },
  {
    icon: 'banner',
    title: 'طراحی بنر و بیلبورد',
    text: 'بنر تبلیغاتی، بنر وب و بیلبورد با در نظر گرفتن فاصله‌ی دید، خوانایی و فضای واقعی نصب.',
    tint: 'blush',
  },
  {
    icon: 'video',
    title: 'تدوین ویدیو',
    text: 'تدوین ویدیو از مرتب‌سازی و ریتم تا زیرنویس و خروجی نهایی متناسب با پلتفرم انتشار.',
    tint: 'mint',
  },
  {
    icon: 'adVideo',
    title: 'محتوای ویدیویی تبلیغاتی',
    text: 'ویدیوی تبلیغاتی کوتاه برای معرفی محصول یا خدمت، با تمرکز بر پیام و سرعت انتقال آن.',
    tint: 'peach',
  },
  {
    icon: 'card',
    title: 'کارت ویزیت و کارت NFC',
    text: 'طراحی کارت ویزیت، از جمله کارت‌های NFC؛ با چیدمان خوانا و جزئیات چاپی درست.',
    tint: 'lavender',
  },
];

export const timeline = [
  {
    year: '۱۴۰۲',
    title: 'شروع تدوین ویدیو',
    text: 'تدوین ویدیو را با ابزارهای ساده و برای یک کانال یوتیوب شروع کردم.',
    tint: 'mint' as const,
  },
  {
    year: '۱۴۰۳',
    title: 'شروع طراحی گرافیک',
    text: 'وارد دنیای گرافیک شدم و با پروژه‌های نمونه، پایه‌های طراحی را تمرین کردم.',
    tint: 'butter' as const,
  },
  {
    year: '۱۴۰۴',
    title: 'ورود به شرکت نوآوران توسعه کسب‌وکار پاژ',
    text: 'به‌عنوان طراح گرافیک وارد شرکت شدم و طراحی پست، استوری و بنر برای شرکت‌های مختلف را حرفه‌ای شروع کردم. دوباره به سمت تدوین ویدیو برگشتم و با ابزارهای حرفه‌ای‌تری کار کردم.',
    tint: 'lavender' as const,
  },
  {
    year: '۱۴۰۵',
    title: 'همکاری با کسب‌وکارهای بزرگ‌تر',
    text: 'با کسب‌وکارهای بزرگ‌تر همکاری کردم. در هر پروژه اول نیاز مخاطب و سبک برند را شناسایی می‌کنم و بعد طراحی را مطابق آن انجام می‌دهم؛ از کارت ویزیت NFC و پست و استوری تا بیلبورد و ویدیوی تبلیغاتی.',
    tint: 'peach' as const,
  },
];

export const tools = [
  {
    name: 'Adobe Photoshop',
    nameFa: 'فتوشاپ',
    mark: 'Ps',
    tone: 'photoshop' as const,
    text: 'طراحی، ترکیب‌بندی، روتوش و آماده‌سازی فایل‌های نهایی برای انتشار و چاپ.',
  },
  {
    name: 'CapCut',
    nameFa: 'کپ‌کات',
    mark: 'CapCut',
    tone: 'capcut' as const,
    text: 'تدوین، ریتم‌گذاری، زیرنویس و خروجی ویدیو برای شبکه‌های اجتماعی.',
  },
];

export const industries = [
  'زنان و زایمان',
  'دندانپزشکی',
  'زیبایی و پوست',
  'کودک و تغذیه',
  'تجارت بین‌المللی',
  'مواد غذایی',
  'ساختمان و پنجره',
  'نرم‌افزار و فناوری',
];

export const industriesNote = {
  title: 'حوزه کاری شما در این فهرست نیست؟',
  text: 'درباره پروژه‌تان با من صحبت کنید؛ حوزه‌های دیگر را هم بررسی می‌کنم.',
  cta: 'گفت‌وگو درباره پروژه',
};

/** Curated picks shown as the editorial "featured" row above the full gallery. */
export const featuredIds = ['story-02', 'banner-01', 'card-01'];

export type VideoItem = {
  title: string;
  caption: string;
  tint: 'peach' | 'mint' | 'lavender';
  /** Optional: put a file in /public and set its path to show it on the hall screen. */
  src?: string;
  poster?: string;
};

export const videoSection = {
  eyebrow: 'ویدیو',
  eyebrowEn: 'MOTION',
  title: 'تدوین و ویدیوی تبلیغاتی',
  lead:
    'ویدیوی تبلیغاتی کوتاه، ریتم مناسب انتشار و زیرنویس فارسی؛ از تدوین ساده تا ساخت ویدیوی معرفی محصول.',
  note:
    'نمونه‌های ویدیویی هنوز در گالری منتشر نشده‌اند. برای دیدن نمونه‌ی ویدیویی یا سفارش تدوین، در تلگرام پیام بدهید.',
  items: [
    { title: 'ویدیوی تبلیغاتی محصول', caption: 'تدوین و زیرنویس', tint: 'peach' as const },
    { title: 'ویدیوی معرفی خدمت', caption: 'ریتم کوتاه برای استوری', tint: 'mint' as const },
    { title: 'ویدیوی مناسبتی', caption: 'کمپین شبکه‌های اجتماعی', tint: 'lavender' as const },
  ] as VideoItem[],
  cta: 'درخواست نمونه‌ی ویدیویی',
};

export const inquiry = {
  eyebrow: 'تماس با من',
  eyebrowEn: 'CONTACT',
  title: 'بیایید ایده بعدی را با هم خلق کنیم.',
  lead:
    'اگر برای برند یا کسب‌وکارتان به طراحی حرفه‌ای نیاز دارید، خوشحال می‌شوم درباره پروژه‌تان صحبت کنیم.',
  cta: 'ارسال درخواست پروژه',
  formNote:
    'با ارسال، پیام آماده در تلگرام باز می‌شود و ارسال نهایی با خودتان است. اگر تلگرام ندارید، همان درخواست را با ایمیل بفرستید.',
  projectTypes: [
    'طراحی گرافیک',
    'طراحی پست و استوری',
    'طراحی هویت بصری',
    'طراحی لوگو',
    'طراحی بنر و بیلبورد',
    'تدوین ویدیو',
    'محتوای ویدیویی تبلیغاتی',
    'کارت ویزیت و کارت NFC',
    'موردی دیگر',
  ],
};

export const footer = {
  tagline: 'طراح گرافیک و تدوینگر',
  copyright: '© Hananeh Pourbehzad',
};
