from pyrogram import Client, filters
from pyrogram.types import Message
from datetime import datetime
import asyncio
import os
import time

# --- API و Token تستی (بعداً با مال خودت جایگزین کن) ---
API_ID = 24322132
API_HASH = "5c8488b8d9db7b55805d9d0c13466d3a"
BOT_TOKEN = "6932792297:AAGHGviWDC1W3tHCeZFaD8bT6m7kPXfUZps"

# --- تنظیمات ---
REQUIRED_CHANNELS = ["@seriyaldooni"]  # کانال‌هایی که عضویت درشون اجباریه
ADMIN_USERS = [651281730]  # ID خودت

app = Client("filmdoni", api_id=API_ID, api_hash=API_HASH, bot_token=BOT_TOKEN)

user_ads = (
    "📢 برای اطلاع از آخرین وضعیت کانال‌های فیلمدونی و دسترسی به سریال‌ها و لینک‌ها، "
    "در کانال محافظ ما عضو بمونید:\n@seriyaldooni\n"
    "❌ خروج = از دست رفتن دسترسی به لینک‌ها"
)

# تابع بررسی عضویت
async def check_subscription(client, user_id):
    for channel in REQUIRED_CHANNELS:
        try:
            member = await client.get_chat_member(channel, user_id)
            if member.status not in ["member", "creator", "administrator"]:
                return False
        except:
            return False
    return True

# شروع
@app.on_message(filters.command("start"))
async def start(client, message: Message):
    is_subscribed = await check_subscription(client, message.from_user.id)
    
    if not is_subscribed:
        channels_list = "\n".join(REQUIRED_CHANNELS)
        await message.reply_text(
            f"❗ برای استفاده از ربات باید اول در کانال(های) زیر عضو بشی:\n\n"
            f"{channels_list}\n\n"
            f"بعد از عضویت دوباره /start رو بزن."
        )
        return

    await message.reply_text(
        "🎬 به ربات رسمی فیلمدونی خوش اومدی!\n\n"
        "اینجا می‌تونی لینک دانلود فیلم‌ها و سریال‌های جدید رو دریافت کنی – فقط برای اعضای کانال‌های رسمی.\n\n"
        "📌 برای اطلاع از وضعیت کانال‌ها، حتماً در کانال محافظ عضو بمون:\n"
        "@seriyaldooni\n\n"
        "🎁 هر لینکی که از کانال ببینی، فقط برای خودت ساخته شده و فایل‌ها بعد از چند دقیقه حذف می‌شن. پس سریع ذخیره کن!\n\n"
        "بزن شروع کنیم..."
    )

# دریافت فایل از ادمین
@app.on_message(filters.private & filters.document & filters.user(ADMIN_USERS))
async def handle_file(client, message: Message):
    sent = await message.copy(chat_id=message.chat.id)
    await message.reply_text(f"✅ فایل ثبت شد!\n\n{user_ads}")
    
    # حذف فایل بعد از 5 دقیقه
    await asyncio.sleep(300)
    try:
        await sent.delete()
    except:
        pass

app.run()
