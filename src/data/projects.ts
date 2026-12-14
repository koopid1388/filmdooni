// Generated from Hananeh Pourbehzad's original portfolio.
// Each entry keeps the source title, caption, details and artwork.
// Add, remove or reorder entries here: the gallery, the hero and the
// entrance hallway all read from this list.
export type ProjectSlide = { src: string; w: number; h: number };

export type ProjectDetail = [string, string];

export type ProjectCategory = "story" | "info" | "banner" | "reel" | "card";

export type Project = {
  id: string;
  category: ProjectCategory;
  categoryLabel: string;
  title: string;
  caption: string;
  details: ProjectDetail[];
  slides: ProjectSlide[];
};

export const categories: { key: ProjectCategory | "all"; label: string }[] = [
  { key: "all", label: "همه‌ی کارها" },
  { key: "story", label: "استوری" },
  { key: "info", label: "اینفوگرافی" },
  { key: "banner", label: "بنر و بیلبورد" },
  { key: "reel", label: "کاور ریلز" },
  { key: "card", label: "کارت ویزیت" },
];

export const projects: Project[] = [
  {
    "id": "story-01",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "رشته استوری آموزشی پیج زنان زایمان",
    "caption": "کیست تخمدان · ۵ اسلاید",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۵ اسلاید · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-abe48c03e4.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-488c9d6259.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-da2c2e0797.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-a601976c66.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-047bccdd1b.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "story-02",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "رشته استوری آموزشی پیج زنان زایمان",
    "caption": "دارو در بارداری · ۶ اسلاید",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۶ اسلاید · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-dbc921df1c.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-36fab6ac90.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-d79162aac4.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-fb9faffb5f.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-eab633f544.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-5f6a7409ce.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "story-03",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "رشته استوری آموزشی پیج زنان زایمان",
    "caption": "یائسگی · ۵ اسلاید",
    "details": [
      [
        "سبک",
        "مینیمال و تکست‌محور"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-875c5e810c.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-5985910f29.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-ab920a4c19.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-1b88b307aa.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-90305df6a6.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "story-04",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "رشته استوری پیج تغذیه کودکان",
    "caption": "دوره بدغذایی کودکان · ۵ اسلاید",
    "details": [
      [
        "موضوع",
        "رشته استوری به صورت داستان‌گویی و دعوت به خرید دوره بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "استفاده از کاراکتر ثابت در حالات مختلف، برای داستان‌گویی و همراه شدن مخاطب"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-4b7e7ef94d.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-1b18807b27.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-0400acd389.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-d53c8e27d4.webp",
        "w": 495,
        "h": 880
      },
      {
        "src": "/projects/p-a7baa8c4b1.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "story-05",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری آموزشی همراه با ارجاع دادن به محصول",
    "caption": "رشته‌ی استوری · ۲ اسلاید · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۲ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-1ee63a12f7.webp",
        "w": 540,
        "h": 860
      },
      {
        "src": "/projects/p-ba7d6f2092.webp",
        "w": 540,
        "h": 860
      }
    ]
  },
  {
    "id": "story-06",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری تبلیغاتی بلک فرایدی · اطلاع‌رسانی",
    "caption": "رشته‌ی ۵ اسلایدی · کمپین بلک فرایدی",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۵ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-266c8c7779.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-4f6deddac7.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-ad6ed62000.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-c9f888b97a.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-773033281c.webp",
        "w": 502,
        "h": 800
      }
    ]
  },
  {
    "id": "story-07",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری صحیح غلط",
    "caption": "تک‌استوری · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "تک‌استوری · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-6edc48e540.webp",
        "w": 540,
        "h": 860
      }
    ]
  },
  {
    "id": "story-08",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری تبلیغاتی بلک فرایدی · محصولات و پیشنهادها",
    "caption": "رشته‌ی ۸ اسلایدی · کمپین بلک فرایدی",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۸ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-8084e0fdc4.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-77b8697681.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-9b712f8bd1.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-1f17e845b8.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-34904884f5.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-07b3bf177d.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-d1a772f1f2.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-d174888844.webp",
        "w": 502,
        "h": 800
      }
    ]
  },
  {
    "id": "story-09",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "رشته استوری مناسبتی روز مادر",
    "caption": "رشته‌ی ۳ اسلایدی · مناسبتی روز مادر",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی استوری · ۳ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ],
      [
        "مناسبت",
        "روز مادر و روز زن"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-1ee3060b2b.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-3ebc97fe2f.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-9b113d8a12.webp",
        "w": 502,
        "h": 800
      }
    ]
  },
  {
    "id": "story-10",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری تبلیغات ورکشاپ",
    "caption": "تک‌استوری · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "تک‌استوری · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-552379c433.webp",
        "w": 540,
        "h": 860
      }
    ]
  },
  {
    "id": "story-11",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری اطلاع‌رسانی",
    "caption": "تک‌استوری · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "تک‌استوری · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-4d57d85799.webp",
        "w": 540,
        "h": 860
      }
    ]
  },
  {
    "id": "story-12",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری رضایت مشتری",
    "caption": "تک‌استوری · ۱۰۸۰×۱۳۵۰",
    "details": [
      [
        "سایز",
        "۱۰۸۰×۱۳۵۰ پیکسل"
      ],
      [
        "توضیحات",
        "بنا بر درخواست مشتری با سایز متفاوت طراحی شد تا برای داخل کانال تلگرامشون هم از همین طراحی استفاده کنن."
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-35437c4ab6.webp",
        "w": 540,
        "h": 675
      }
    ]
  },
  {
    "id": "story-13",
    "category": "story",
    "categoryLabel": "استوری",
    "title": "استوری رضایت مشتری",
    "caption": "تک‌استوری · ۱۰۸۰×۱۳۵۰",
    "details": [
      [
        "سایز",
        "۱۰۸۰×۱۳۵۰ پیکسل"
      ],
      [
        "توضیحات",
        "بنا بر درخواست مشتری با سایز متفاوت طراحی شد تا برای داخل کانال تلگرامشون هم از همین طراحی استفاده کنن."
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-0e7274acb3.webp",
        "w": 540,
        "h": 675
      }
    ]
  },
  {
    "id": "info-01",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "ممنوعیت مزوتراپی",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-0579f61f1e.webp",
        "w": 640,
        "h": 800
      }
    ]
  },
  {
    "id": "info-02",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "نیاز به استراحت بعد از تزریق لوکسیوا",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-8ee44051d5.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-03",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "کوکتل Eye Contour",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-b2e84b355c.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-04",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "اینفوگرافی هیرمن",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-9d488ad6e9.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-05",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "اینفوگرافی مزوماتریکس",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-0cfeb07b14.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-06",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "مزوژل لوکسیوا ساخت کجاست؟",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-090b199239.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-07",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "کاربردهای مزوژل لوکسیوا در نواحی مختلف",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c8a9812462.webp",
        "w": 553,
        "h": 880
      }
    ]
  },
  {
    "id": "info-08",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "ماندگاری مزوژل لوکسیوا",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-4c151973dd.webp",
        "w": 553,
        "h": 880
      }
    ]
  },
  {
    "id": "info-09",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "مراقبت‌های بعد از تزریق مزوژل لوکسیوا (۱)",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-377407c6f2.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-10",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "مراقبت‌های بعد از تزریق مزوژل لوکسیوا (۲)",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-6f3e8f5797.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-11",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "معرفی لوکسیوا",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-3d5c651ec5.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "info-12",
    "category": "info",
    "categoryLabel": "اینفوگرافی",
    "title": "اینفوگرافی محصول",
    "caption": "روند اثرگذاری F-MELACLEAR",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-aaf7bb9d50.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-01",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر تبلیغاتی بلک فرایدی",
    "caption": "افقی · ۱۴۰۰×۸۰۰",
    "details": [
      [
        "قالب و ابعاد",
        "افقی · ۱۴۰۰×۸۰۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-01f6f59d78.webp",
        "w": 720,
        "h": 411
      }
    ]
  },
  {
    "id": "banner-02",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "رشته‌ی تبلیغاتی بلک فرایدی · اطلاع‌رسانی",
    "caption": "۵ اسلاید · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی تبلیغاتی · ۵ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-266c8c7779.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-4f6deddac7.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-ad6ed62000.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-c9f888b97a.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-773033281c.webp",
        "w": 502,
        "h": 800
      }
    ]
  },
  {
    "id": "banner-03",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "رشته‌ی تبلیغاتی بلک فرایدی · محصولات و پیشنهادها",
    "caption": "۸ اسلاید · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "رشته‌ی تبلیغاتی · ۸ اسلاید · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-8084e0fdc4.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-77b8697681.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-9b712f8bd1.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-1f17e845b8.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-34904884f5.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-07b3bf177d.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-d1a772f1f2.webp",
        "w": 502,
        "h": 800
      },
      {
        "src": "/projects/p-d174888844.webp",
        "w": 502,
        "h": 800
      }
    ]
  },
  {
    "id": "banner-04",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "کمپین روز مادر",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-cf15802ee3.webp",
        "w": 540,
        "h": 960
      }
    ]
  },
  {
    "id": "banner-05",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر پرداخت اقساطی",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-95eace8fec.webp",
        "w": 540,
        "h": 960
      }
    ]
  },
  {
    "id": "banner-06",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر پرداخت اقساطی",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-68f6265193.webp",
        "w": 540,
        "h": 960
      }
    ]
  },
  {
    "id": "banner-07",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر پرداخت اقساطی",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-bf1397dbc9.webp",
        "w": 540,
        "h": 960
      }
    ]
  },
  {
    "id": "banner-08",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر پیامک جشنواره",
    "caption": "عمودی · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-61e54ec5aa.webp",
        "w": 552,
        "h": 879
      }
    ]
  },
  {
    "id": "banner-09",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "اطلاعات جشنواره در پیامک",
    "caption": "عمودی · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-b633311e8d.webp",
        "w": 552,
        "h": 879
      }
    ]
  },
  {
    "id": "banner-10",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "یادآوری تخفیف فیوژن",
    "caption": "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-24db58bdc8.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-11",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "روزهای آخر تخفیف",
    "caption": "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-72091534e2.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-12",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "پیشنهاد ۱+۱=۳ · F-HA",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-7234a3c2c8.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "banner-13",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "تولید محتوا · روژی (استوری)",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-32a43069f5.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "banner-14",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "تولید محتوا · روژی (بنر افقی)",
    "caption": "افقی · ۱۴۰۰×۶۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "افقی · ۱۴۰۰×۶۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-12647fe7bb.webp",
        "w": 800,
        "h": 354
      }
    ]
  },
  {
    "id": "banner-15",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "معرفی ریمل روژی (۱)",
    "caption": "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c7596b73ed.webp",
        "w": 640,
        "h": 800
      }
    ]
  },
  {
    "id": "banner-16",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "معرفی ریمل روژی (۲)",
    "caption": "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-404ec5ae95.webp",
        "w": 640,
        "h": 800
      }
    ]
  },
  {
    "id": "banner-17",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "تولید محتوای قبل و بعد",
    "caption": "عمودی · ۱۰۸۰×۱۷۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی · ۱۰۸۰×۱۷۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c5abb23762.webp",
        "w": 552,
        "h": 879
      }
    ]
  },
  {
    "id": "banner-18",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "سورپرایز · فصل بعدی فیوژن",
    "caption": "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰",
    "details": [
      [
        "قالب و ابعاد",
        "استوری ۹:۱۶ · ۱۰۸۰×۱۹۲۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-2d8a9104a2.webp",
        "w": 495,
        "h": 880
      }
    ]
  },
  {
    "id": "banner-19",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "مزوژل لوکسیوا ساخت کجاست؟",
    "caption": "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c9d22158d8.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-20",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "معرفی لوکسیوا",
    "caption": "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-0e012131ea.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-21",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "ممنوعیات بعد از تزریق",
    "caption": "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۸۰×۱۰۸۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-cef60b65d2.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "banner-22",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر پاژ",
    "caption": "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰",
    "details": [
      [
        "قالب و ابعاد",
        "عمودی ۴:۵ · ۱۰۸۰×۱۳۵۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-acd449f036.webp",
        "w": 640,
        "h": 800
      }
    ]
  },
  {
    "id": "banner-23",
    "category": "banner",
    "categoryLabel": "بنر و بیلبورد",
    "title": "بنر ابیورد",
    "caption": "مربع ۱:۱ · ۱۰۰۰×۱۰۰۰",
    "details": [
      [
        "قالب و ابعاد",
        "مربع ۱:۱ · ۱۰۰۰×۱۰۰۰ پیکسل"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c811cf30ac.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "reel-01",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "مشکل حسی",
    "caption": "یکی از دلایل بدغذایی · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-f8f67e26bb.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-02",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "اشتباه بزرگ",
    "caption": "در شروع تغذیه کمکی · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-36b7f9164c.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-03",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "این کار رو بکن",
    "caption": "اگر کودکت حرف نمی‌زنه · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-3d54bd8ff5.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-04",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "بزرگترین اشتباه",
    "caption": "در بدغذایی کودکان · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-467e7fb7d0.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-05",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "دوره جامع درمان",
    "caption": "بد غذایی کودکت رو درمان کن! · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-dfdb33dbbd.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-06",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "بهترین غذاها",
    "caption": "برای استخوان سازی کودک · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-ec4c7a95ab.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-07",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "فنجان حسی کودک",
    "caption": "گنجایش حسی هر کودک چجوریه؟ · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-dddf8f4b26.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-08",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "واقعیت یا شایعه؟",
    "caption": "زینک و آرژنین برای قد · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-30adf6a472.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "reel-09",
    "category": "reel",
    "categoryLabel": "کاور ریلز",
    "title": "دوره تغذیه کمکی",
    "caption": "مشاوره و پشتیبانی · پیج یامی‌پلی",
    "details": [
      [
        "موضوع",
        "پیج مربوط به درمان بدغذایی کودکان"
      ],
      [
        "مفهوم و ایده",
        "رنگ‌ها برگرفته از رنگ لوگوی برند"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-fa1b5b08a1.webp",
        "w": 450,
        "h": 800
      }
    ]
  },
  {
    "id": "card-01",
    "category": "card",
    "categoryLabel": "کارت ویزیت",
    "title": "کارت ویزیت پروژه رصین",
    "caption": "ارائه‌ی کار به‌صورت موکاپ",
    "details": [
      [
        "توضیحات",
        "پروژه رصین: تجارت بین‌المللی ایران عراق"
      ],
      [
        "سبک",
        "مینیمال، NFC"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-26c93dd55a.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "card-02",
    "category": "card",
    "categoryLabel": "کارت ویزیت",
    "title": "کارت ویزیت برند برنج فلاح",
    "caption": "ارائه‌ی کار به‌صورت موکاپ",
    "details": [
      [
        "قالب",
        "ارائه‌ی کار به‌صورت موکاپ"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-c51288c9c3.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "card-03",
    "category": "card",
    "categoryLabel": "کارت ویزیت",
    "title": "کارت ویزیت برند بین‌المللی رضا انرژی",
    "caption": "ارائه‌ی کار به‌صورت موکاپ",
    "details": [
      [
        "قالب",
        "ارائه‌ی کار به‌صورت موکاپ"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-be37f0647a.webp",
        "w": 640,
        "h": 640
      }
    ]
  },
  {
    "id": "card-04",
    "category": "card",
    "categoryLabel": "کارت ویزیت",
    "title": "کارت ویزیت تاجر بین‌المللی آسیه موسوی",
    "caption": "ارائه‌ی کار به‌صورت موکاپ",
    "details": [
      [
        "قالب",
        "ارائه‌ی کار به‌صورت موکاپ"
      ]
    ],
    "slides": [
      {
        "src": "/projects/p-3062936abd.webp",
        "w": 640,
        "h": 640
      }
    ]
  }
];
