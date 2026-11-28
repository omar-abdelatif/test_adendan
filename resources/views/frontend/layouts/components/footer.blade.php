<footer class="site-footer">
    <div class="footer-info">
        <div class="container footer-info__grid">
            <div>
                <span class="kicker">للتبرع والدفع</span>
                <div class="account">
                    <span class="dot" style="background:#E2F0EC;color:#075D63"><svg class="icon" aria-hidden="true"><use href="#i-bank"/></svg></span>
                    <div><small>حساب بنك القاهرة</small><b><bdi dir="ltr" class="num" id="footer-bank-account">00405010000670</bdi></b></div>
                    <button class="copy" type="button" data-copy="#footer-bank-account" hidden>نسخ</button>
                </div>
                <div class="account">
                    <span class="dot" style="background:#FBE7DF;color:#A9512F"><svg class="icon" aria-hidden="true"><use href="#i-wallet"/></svg></span>
                    <div><small>فودافون كاش</small><b class="account__note">الرقم موجود في التطبيق، أو اتصل بالدار</b></div>
                </div>
            </div>
            <div>
                <span class="kicker">تواصل معنا</span>
                <ul class="footer-contact">
                    <li><svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg><a href="tel:+20223902313"><bdi dir="ltr" class="num">02 23902313</bdi></a></li>
                    <li><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg><a href="https://www.google.com/maps/search/?api=1&amp;query=15+El+Menoufy+St+Abdeen+Cairo" rel="noopener" target="_blank">١٥ شارع المنوفي، عابدين، القاهرة</a></li>
                    <li><svg class="icon" aria-hidden="true"><use href="#i-mail"/></svg><a class="email" href="mailto:adandanassociation568@gmail.com"><bdi dir="ltr">adandanassociation568@gmail.com</bdi></a></li>
                </ul>
            </div>
            <div>
                <span class="kicker">تابعنا</span>
                <p class="footer-note">أخبار الجمعية ومناسباتها أول بأول على صفحتنا.</p>
                <div class="socials" aria-label="حسابات التواصل">
                    <a href="https://www.facebook.com/adandanassociation568" rel="noopener" target="_blank" aria-label="فيسبوك"><svg class="icon"><use href="#i-fb"/></svg></a>
                </div>
            </div>
        </div>
    </div>
    <img class="site-footer__art" src="{{ asset('assets/site/img/footer-nile.jpg') }}" width="1600" height="251" loading="lazy" decoding="async" alt="">
    <div class="band band--navy" aria-hidden="true"></div>
    <div class="site-footer__bar">
        <div class="container">
            <span>© {{ now()->year }} جمعية أدندان الخيرية · مشهرة برقم ٥٦٨</span>
            <span>من النيل .. لأهلنا دايماً</span>
            <span class="site-footer__credit">تم التطوير بواسطة <a href="https://wa.me/+201062760141">عمر عبد اللطيف حسن</a></span>
        </div>
    </div>
</footer>
@include('frontend.layouts.assets.scripts')
