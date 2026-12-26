(function () {
  "use strict";

  var cfg = window.jsdAssistantConfig || {};
  var root = document.getElementById("jsd-chat");
  if (!root) return;

  var els = {
    launcher: root.querySelector("[data-chat-launcher]"),
    launcherText: root.querySelector("[data-chat-launcher-text]"),
    panel: root.querySelector("[data-chat-panel]"),
    title: root.querySelector("[data-chat-title]"),
    subtitle: root.querySelector("[data-chat-subtitle]"),
    restart: root.querySelector("[data-chat-restart]"),
    minimize: root.querySelector("[data-chat-minimize]"),
    close: root.querySelector("[data-chat-close]"),
    languageLabel: root.querySelector("[data-chat-language-label]"),
    localeButtons: Array.prototype.slice.call(root.querySelectorAll("[data-chat-locale]")),
    body: root.querySelector("[data-chat-body]"),
    quick: root.querySelector("[data-chat-quick]"),
    form: root.querySelector("[data-chat-form]"),
    input: root.querySelector("[data-chat-input]"),
    inputLabel: root.querySelector("[data-chat-input-label]"),
    send: root.querySelector("[data-chat-send]"),
    notice: root.querySelector("[data-chat-notice]")
  };

  var STRINGS = {
    en: {
      appTitle: "JSD Paints Assistant",
      appSubtitle: "AI paint guide",
      launcher: "Chat with us",
      openLabel: "Open JSD Paints Assistant chat",
      restartLabel: "Restart conversation",
      minimizeLabel: "Minimize chat",
      closeLabel: "Close chat",
      languageLabel: "Language",
      inputPlaceholder: "Ask about paints, orders or delivery…",
      inputPlaceholderArea: "Enter area in sq ft…",
      inputPlaceholderCoats: "Enter number of coats…",
      inputPlaceholderCoverage: "Enter label coverage (sq ft/L)…",
      sendLabel: "Send message",
      quickLabel: "Quick replies",
      thinkingLabel: "JSD is typing…",
      notice: "AI assistant for JSD Paints. Replies may be automated — verify prices and specifications with JSD. Please don't share passwords, card or payment details.",
      welcome: "Hi! I'm the JSD Paints Assistant. Ask me about our paints, live store prices and stock, choosing a product, paint quantity, delivery, returns or dealer enquiries. How can I help?",
      welcomeBack: "What would you like to do?",
      greet: "Hello! Welcome to JSD Paints. I can help you explore paints, choose a product, estimate paint quantity, track an order, or connect you with our team. What would you like to know?",
      thanks: "You're welcome! If you need anything else about JSD Paints products, painting guidance or an order, just ask.",
      bye: "Thank you for visiting JSD Paints. Have a great day!",
      productsIntro: "Choose a category to explore:",
      categoryIntro: "{category} — choose a product to see live price and stock:",
      searchIntro: "Here are the matching products:",
      productPacksLabel: "Available packs",
      priceOnRequest: "Price on request",
      inStockLabel: "In stock",
      outOfStockLabel: "Out of stock",
      viewProduct: "View product",
      enquireWhatsApp: "Ask on WhatsApp",
      productMeta: "{packs} pack(s) · from {price}",
      productMetaRequest: "{packs} pack(s) · price on request",
      moreInCategory: "More in {category}",
      backToCategories: "Back to categories",
      viewCategory: "View {category}",
      chooseIntro: "Where do you want to paint?",
      recommendIntro: "Based on your choice, here are products from the store:",
      calcIntro: "Let's estimate how much paint you need using the coverage printed on your pack label. What are you painting?",
      calcAskArea: "What is the paintable area in square feet? Type a number or choose one below.",
      calcAskCoats: "How many coats do you plan to apply?",
      calcAskCoverage: "What coverage does your pack label state, in sq ft per litre? Enter the number from your label.",
      calcNoCoverage: "JSD does not publish one coverage figure for every product because it varies by product, pack and surface. Please check your pack label or ask our team for the current Technical Data Sheet. I won't assume a figure.",
      calcInvalidArea: "Please enter a valid area in square feet, for example 1000.",
      calcInvalidCoats: "Please enter the number of coats as a whole number, for example 2.",
      calcInvalidCoverage: "Please enter a valid coverage in sq ft per litre from your pack label, for example 120.",
      calcResult: "For {area} sq ft with {coats} coat(s), using a label coverage of {coverage} sq ft/L: base requirement ≈ {base} L. With a suggested 10% wastage allowance: ≈ {total} L. Formula: area × coats ÷ coverage, plus ~10% wastage.",
      calcResultNote: "Use the coverage printed on your pack, as real coverage varies by product and surface. Confirm the final quantity and pack sizes with JSD.",
      calcPacks: "Pack sizes listed in {category}: {packs}. Ask our team to match the litres to the right packs.",
      trackIntro: "You can check order status securely from the Order Tracking page or sign in to My Account. Please don't share order numbers, passwords or payment details in chat.",
      shippingIntro: "We accept addresses across all Indian states and union territories. Courier serviceability, shipping charges and delivery estimates are confirmed by the JSD team before dispatch; delivery to every PIN code is not guaranteed. Returns and refunds are reviewed case by case.",
      dealerIntro: "For dealer and distributor enquiries, use the dealer enquiry form or message the JSD team on WhatsApp. You can also review the JSD business plans.",
      supportIntro: "Choose a contact option to reach the JSD Paints team. Enquiries are welcome during business hours.",
      catalogUnavailable: "Live store product data could not be loaded right now. You can browse the shop or contact the JSD team on WhatsApp.",
      fallbackNotice: "I'm having trouble reaching the AI assistant right now, but I can still help with the options below or connect you with the JSD team.",
      fallbackGeneric: "I couldn't find a matching answer just now. Please try a quick option below or contact JSD Paints on WhatsApp for help.",
      qrExplore: "Explore products",
      qrChoose: "Help me choose paint",
      qrCalc: "Paint quantity calculator",
      qrTrack: "Track order",
      qrShipping: "Shipping & returns",
      qrDealer: "Dealer / distributor",
      qrSupport: "WhatsApp & support",
      qrMainMenu: "Main menu",
      qrBack: "Back",
      qrViewCategory: "View {category}",
      qrCalcAgain: "Calculate again",
      qrAskWhatsapp: "Ask on WhatsApp",
      qrNoCoverage: "I don't know the coverage",
      qrArea300: "300 sq ft",
      qrArea600: "600 sq ft",
      qrArea1000: "1,000 sq ft",
      qrCoat1: "1 coat",
      qrCoat2: "2 coats",
      qrCoat3: "3 coats",
      surfaceInterior: "Interior walls",
      surfaceExterior: "Exterior walls",
      surfaceCeiling: "Ceiling",
      surfaceTerrace: "Terrace / damp proof",
      surfaceGlossy: "Glossy finish",
      surfacePrimer: "Primer",
      surfaceSpeciality: "Speciality / floor",
      linkTrack: "Order Tracking page",
      linkAccount: "My Account",
      linkContact: "Contact page",
      linkShipping: "Shipping & Delivery Policy",
      linkRefund: "Return & Refund Policy",
      linkFaqs: "FAQs",
      linkDealerForm: "Dealer enquiry form",
      linkBusinessPlans: "Business opportunities",
      linkShop: "Shop all products",
      linkPrivacy: "Privacy Policy",
      faqShipping: "We accept addresses across all Indian states and union territories. Courier serviceability, shipping charges and delivery estimates are confirmed by the JSD team before dispatch; delivery to every PIN code is not guaranteed. Shipping policy: {url}",
      faqReturns: "Returns and refunds are reviewed case by case. If a product arrives damaged, leaking or different from what you ordered, contact JSD as soon as possible with your order number and photos; do not return any product without contacting JSD first. Return policy: {url}",
      faqPayment: "The store is being configured for UPI, debit cards, credit cards and net banking through an official Indian payment gateway. Card details are never stored by JSD Paints. Please don't share card numbers, UPI PINs or passwords in chat.",
      faqTracking: "Check order status securely from Order Tracking or My Account. Please don't share order numbers, passwords or payment details in chat.",
      faqWarranty: "The current JSD price list states a 5-year company warranty. Confirm product-wise coverage and conditions with the JSD team before you buy.",
      faqCoverage: "Coverage and drying time depend on the product, pack and surface. Check the pack label or request the current Technical Data Sheet from JSD before you start work.",
      faqContact: "Sales & WhatsApp: {whatsapp}. Phone: {phone}. Address: {address}. Contact page: {url}"
    },
    ta: {
      appTitle: "JSD Paints Assistant",
      appSubtitle: "AI பெயிண்ட் வழிகாட்டி",
      launcher: "அரட்டையிடுங்கள்",
      openLabel: "JSD Paints உதவியாளர் அரட்டையைத் திறக்க",
      restartLabel: "உரையாடலை மறுதொடக்கம் செய்",
      minimizeLabel: "அரட்டையைச் சிறிதாக்கு",
      closeLabel: "அரட்டையை மூடு",
      languageLabel: "மொழி",
      inputPlaceholder: "பெயிண்ட், ஆர்டர் அல்லது டெலிவரி பற்றி கேட்கவும்…",
      inputPlaceholderArea: "பரப்பளவை சதுர அடியில் உள்ளிடவும்…",
      inputPlaceholderCoats: "கோட்களின் எண்ணிக்கையை உள்ளிடவும்…",
      inputPlaceholderCoverage: "லேபிள் கவரேஜை உள்ளிடவும் (சதுர அடி/லிட்டர்)…",
      sendLabel: "செய்தியை அனுப்பு",
      quickLabel: "விரைவு பதில்கள்",
      thinkingLabel: "JSD பதிலளிக்கிறது…",
      notice: "JSD Paints-க்கான AI உதவியாளர். பதில்கள் தானியங்கியாக இருக்கலாம் — விலை மற்றும் விவரங்களை JSD-யிடம் உறுதிப்படுத்தவும். கடவுச்சொல், கார்டு அல்லது பணம் செலுத்தும் விவரங்களைப் பகிர வேண்டாம்.",
      welcome: "வணக்கம்! நான் JSD Paints உதவியாளர். பெயிண்ட்கள், நேரடி ஸ்டோர் விலை மற்றும் ஸ்டாக், பொருள் தேர்வு, தேவையான அளவு, டெலிவரி, ரிட்டர்ன் அல்லது டீலர் விசாரணைகள் பற்றி கேட்கலாம். எப்படி உதவட்டுமா?",
      welcomeBack: "அடுத்ததாக என்ன செய்ய விரும்புகிறீர்கள்?",
      greet: "வணக்கம்! JSD Paints-க்கு வரவேற்கிறோம். பெயிண்ட்களைப் பார்க்க, பொருளைத் தேர்வு செய்ய, அளவைக் கணக்கிட, ஆர்டரைக் கண்காணிக்க அல்லது குழுவைத் தொடர்புகொள்ள நான் உதவுவேன். என்ன அறிய விரும்புகிறீர்கள்?",
      thanks: "மிக்க நன்றி! JSD Paints பொருட்கள் அல்லது ஆர்டர் பற்றி வேறு ஏதாவது தேவைப்பட்டால் கேட்கலாம்.",
      bye: "JSD Paints-ஐ பார்வையிட்டதற்கு நன்றி. நல்ல நாள் அமையட்டும்!",
      productsIntro: "பார்க்க வேண்டிய வகையைத் தேர்ந்தெடுக்கவும்:",
      categoryIntro: "{category} — நேரடி விலை மற்றும் ஸ்டாக்கைப் பார்க்க பொருளைத் தேர்ந்தெடுக்கவும்:",
      searchIntro: "பொருந்தும் பொருட்கள் இதோ:",
      productPacksLabel: "கிடைக்கும் பேக்குகள்",
      priceOnRequest: "விலை விசாரணையில்",
      inStockLabel: "ஸ்டாக்கில் உள்ளது",
      outOfStockLabel: "ஸ்டாக் இல்லை",
      viewProduct: "பொருளைப் பார்க்க",
      enquireWhatsApp: "வாட்ஸ்அப்பில் கேட்க",
      productMeta: "{packs} பேக்(கள்) · {price} முதல்",
      productMetaRequest: "{packs} பேக்(கள்) · விலை விசாரணையில்",
      moreInCategory: "{category} மேலும் பார்க்க",
      backToCategories: "வகைகளுக்குத் திரும்பு",
      viewCategory: "{category} பார்க்க",
      chooseIntro: "எங்கே பெயிண்ட் அடிக்க விரும்புகிறீர்கள்?",
      recommendIntro: "உங்கள் தேர்வின் அடிப்படையில் ஸ்டோரில் உள்ள பொருட்கள்:",
      calcIntro: "உங்கள் பேக் லேபிளில் உள்ள கவரேஜைப் பயன்படுத்தி தேவையான அளவைக் கணக்கிடுவோம். எதற்கு பெயிண்ட் அடிக்கிறீர்கள்?",
      calcAskArea: "பெயிண்ட் அடிக்க வேண்டிய பரப்பளவு எத்தனை சதுர அடி? எண்ணை உள்ளிடவும் அல்லது கீழே தேர்ந்தெடுக்கவும்.",
      calcAskCoats: "எத்தனை கோட் (பூச்சு) அடிக்க விரும்புகிறீர்கள்?",
      calcAskCoverage: "உங்கள் பேக் லேபிளில் உள்ள கவரேஜ் எவ்வளவு (சதுர அடி/லிட்டர்)? லேபிளில் உள்ள எண்ணை உள்ளிடவும்.",
      calcNoCoverage: "பொருள், பேக் மற்றும் தளத்தைப் பொறுத்து கவரேஜ் மாறுவதால், ஒவ்வொரு பொருளுக்கும் ஒரே கவரேஜ் எண்ணை JSD வெளியிடவில்லை. உங்கள் பேக் லேபிளைப் பார்க்கவும் அல்லது தற்போதைய டெக்னிக்கல் டேட்டா ஷீட்டுக்கு எங்கள் குழுவைத் தொடர்புகொள்ளவும். நான் எந்த எண்ணையும் ஊகிக்க மாட்டேன்.",
      calcInvalidArea: "சரியான பரப்பளவை சதுர அடியில் உள்ளிடவும், எடுத்துக்காட்டு 1000.",
      calcInvalidCoats: "கோட்களின் எண்ணிக்கையை முழு எண்ணாக உள்ளிடவும், எடுத்துக்காட்டு 2.",
      calcInvalidCoverage: "பேக் லேபிளில் உள்ள சரியான கவரேஜை (சதுர அடி/லிட்டர்) உள்ளிடவும், எடுத்துக்காட்டு 120.",
      calcResult: "{area} சதுர அடி, {coats} கோட், லேபிள் கவரேஜ் {coverage} சதுர அடி/லிட்டர்: அடிப்படை தேவை ≈ {base} லிட்டர். சுமார் 10% வீணைச் சேர்த்த பிறகு: ≈ {total} லிட்டர். சூத்திரம்: பரப்பளவு × கோட் ÷ கவரேஜ், + சுமார் 10% வீண்.",
      calcResultNote: "உண்மையான கவரேஜ் பொருள் மற்றும் தளத்தைப் பொறுத்து மாறும் என்பதால், பேக்கில் அச்சிடப்பட்ட கவரேஜைப் பயன்படுத்தவும். இறுதி அளவு மற்றும் பேக் அளவுகளை JSD-யிடம் உறுதிப்படுத்தவும்.",
      calcPacks: "{category} பிரிவில் உள்ள பேக் அளவுகள்: {packs}. தேவையான லிட்டருக்கு ஏற்ற பேக்குகளைத் தேர்ந்தெடுக்க எங்கள் குழுவைக் கேட்கவும்.",
      trackIntro: "ஆர்டர் நிலையை பாதுகாப்பாக Order Tracking பக்கத்தில் அல்லது My Account-ல் உள்நுழைந்து பார்க்கலாம். அரட்டையில் ஆர்டர் எண், கடவுச்சொல் அல்லது பணம் செலுத்தும் விவரங்களைப் பகிர வேண்டாம்.",
      shippingIntro: "இந்தியாவின் அனைத்து மாநிலங்கள் மற்றும் யூனியன் பிரதேசங்களிலிருந்தும் முகவரிகள் ஏற்கப்படும். கூரியர் சேவை, ஷிப்பிங் கட்டணம் மற்றும் டெலிவரி மதிப்பீடு ஆர்டர் அனுப்பப்படும் முன் JSD குழுவால் உறுதிப்படுத்தப்படும்; அனைத்து PIN கோடுகளுக்கும் டெலிவரி உறுதி செய்யப்படவில்லை. ரிட்டர்ன் மற்றும் ரீஃபண்ட் வழக்கு வாரியாக பரிசீலிக்கப்படும்.",
      dealerIntro: "டீலர் மற்றும் விநியோகஸ்தர் விசாரணைகளுக்கு டீலர் விசாரணை படிவத்தைப் பயன்படுத்தவும் அல்லது வாட்ஸ்அப்பில் JSD குழுவுக்கு செய்தி அனுப்பவும். JSD வணிக திட்டங்களையும் பார்க்கலாம்.",
      supportIntro: "JSD Paints குழுவைத் தொடர்புகொள்ள ஒரு வழியைத் தேர்ந்தெடுக்கவும். அலுவலக நேரங்களில் விசாரணைகள் வரவேற்கப்படுகின்றன.",
      catalogUnavailable: "தற்போது ஸ்டோர் பொருள் தரவை ஏற்ற முடியவில்லை. கடையில் பார்க்கலாம் அல்லது வாட்ஸ்அப்பில் JSD குழுவைத் தொடர்புகொள்ளலாம்.",
      fallbackNotice: "இப்போது AI உதவியாளரை அணுகுவதில் சிக்கல் உள்ளது, ஆனால் கீழே உள்ள விருப்பங்களில் தொடர்ந்து உதவ முடியும் அல்லது JSD குழுவைத் தொடர்புகொள்ள உதவுவேன்.",
      fallbackGeneric: "தற்போது பொருத்தமான பதிலைக் கண்டறிய முடியவில்லை. கீழே உள்ள விருப்பத்தை முயற்சிக்கவும் அல்லது வாட்ஸ்அப்பில் JSD Paints-ஐ தொடர்புகொள்ளவும்.",
      qrExplore: "பொருட்களைப் பார்க்க",
      qrChoose: "பெயிண்ட் தேர்வில் உதவி",
      qrCalc: "பெயிண்ட் அளவு கணக்கீடு",
      qrTrack: "ஆர்டர் டிராக்",
      qrShipping: "ஷிப்பிங் & ரிட்டர்ன்",
      qrDealer: "டீலர் / விநியோகஸ்தர்",
      qrSupport: "வாட்ஸ்அப் & உதவி",
      qrMainMenu: "முகப்பு மெனு",
      qrBack: "பின்செல்",
      qrViewCategory: "{category} பார்க்க",
      qrCalcAgain: "மீண்டும் கணக்கிடு",
      qrAskWhatsapp: "வாட்ஸ்அப்பில் கேட்க",
      qrNoCoverage: "கவரேஜ் எனக்குத் தெரியாது",
      qrArea300: "300 சதுர அடி",
      qrArea600: "600 சதுர அடி",
      qrArea1000: "1,000 சதுர அடி",
      qrCoat1: "1 கோட்",
      qrCoat2: "2 கோட்",
      qrCoat3: "3 கோட்",
      surfaceInterior: "உட்புற சுவர்",
      surfaceExterior: "வெளிப்புற சுவர்",
      surfaceCeiling: "கூரை",
      surfaceTerrace: "டெரேஸ் / ஈரப்பதம்",
      surfaceGlossy: "க்ளாசி ஃபினிஷ்",
      surfacePrimer: "ப்ரைமர்",
      surfaceSpeciality: "சிறப்பு / தரை",
      linkTrack: "Order Tracking பக்கம்",
      linkAccount: "My Account",
      linkContact: "தொடர்பு பக்கம்",
      linkShipping: "ஷிப்பிங் & டெலிவரி கொள்கை",
      linkRefund: "ரிட்டர்ன் & ரீஃபண்ட் கொள்கை",
      linkFaqs: "அடிக்கடி கேட்கப்படும் கேள்விகள்",
      linkDealerForm: "டீலர் விசாரணை படிவம்",
      linkBusinessPlans: "வணிக வாய்ப்புகள்",
      linkShop: "அனைத்து பொருட்களையும் பார்க்க",
      linkPrivacy: "தனியுரிமை கொள்கை",
      faqShipping: "இந்தியாவின் அனைத்து மாநிலங்கள் மற்றும் யூனியன் பிரதேசங்களிலிருந்தும் முகவரிகள் ஏற்கப்படும். கூரியர் சேவை, ஷிப்பிங் கட்டணம் மற்றும் டெலிவரி மதிப்பீடு ஆர்டர் அனுப்பப்படும் முன் JSD குழுவால் உறுதிப்படுத்தப்படும்; அனைத்து PIN கோடுகளுக்கும் டெலிவரி உறுதி செய்யப்படவில்லை. ஷிப்பிங் கொள்கை: {url}",
      faqReturns: "பொருட்கள் சேதமாக, கசிந்து அல்லது தவறாக வந்தால், ஆர்டர் எண் மற்றும் புகைப்படங்களுடன் விரைவில் JSD-ஐ தொடர்புகொள்ளவும்; முதலில் JSD-ஐ தொடர்புகொள்ளாமல் எந்த பொருளையும் திருப்பி அனுப்ப வேண்டாம். ரிட்டர்ன் கொள்கை: {url}",
      faqPayment: "இந்த ஸ்டோர் அதிகாரப்பூர்வ இந்திய பேமெண்ட் கேட்வே மூலம் UPI, டெபிட் கார்டு, கிரெடிட் கார்டு மற்றும் நெட் பேங்கிங்கிற்கு தயாராகி வருகிறது. கார்டு விவரங்களை JSD Paints சேமிப்பதில்லை. அரட்டையில் கார்டு எண், UPI PIN அல்லது கடவுச்சொல்லைப் பகிர வேண்டாம்.",
      faqTracking: "ஆர்டர் நிலையை பாதுகாப்பாக Order Tracking அல்லது My Account பக்கத்தில் பார்க்கலாம். அரட்டையில் ஆர்டர் எண், கடவுச்சொல் அல்லது பணம் செலுத்தும் விவரங்களைப் பகிர வேண்டாம்.",
      faqWarranty: "தற்போதைய JSD விலைப்பட்டியலின்படி 5 ஆண்டு நிறுவன உத்தரவாதம் உள்ளது. வாங்கும் முன் பொருள் வாரியான கவரேஜ் மற்றும் நிபந்தனைகளை JSD குழுவிடம் உறுதிப்படுத்தவும்.",
      faqCoverage: "கவரேஜ் மற்றும் உலரும் நேரம் பொருள், பேக் மற்றும் தளத்தைப் பொறுத்து மாறும். வேலையைத் தொடங்கும் முன் பேக் லேபிளைப் பார்க்கவும் அல்லது தற்போதைய டெக்னிக்கல் டேட்டா ஷீட்டை JSD-யிடம் கேட்கவும்.",
      faqContact: "விற்பனை & வாட்ஸ்அப்: {whatsapp}. தொலைபேசி: {phone}. முகவரி: {address}. தொடர்பு பக்கம்: {url}"
    }
  };

  var CATEGORY_NAMES = {
    "interior-paints": { en: "Interior Paints", ta: "உட்புற பெயிண்ட்கள்" },
    "exterior-paints": { en: "Exterior Paints", ta: "வெளிப்புற பெயிண்ட்கள்" },
    primers: { en: "Primers", ta: "ப்ரைமர்கள்" },
    "damp-proof-waterproofing": { en: "Damp Proof & Waterproofing", ta: "ஈரப்பதம் தடுப்பு & நீர்ப்புகாப்பு" },
    "ceiling-paints": { en: "Ceiling Paints", ta: "கூரை பெயிண்ட்கள்" },
    "glossy-matte-finishes": { en: "Glossy & Matte Finishes", ta: "க்ளாசி & மேட் ஃபினிஷ்கள்" },
    "base-paints": { en: "Base Paints", ta: "பேஸ் பெயிண்ட்கள்" },
    "speciality-coatings": { en: "Speciality Coatings", ta: "சிறப்பு பூச்சுகள்" }
  };

  var SURFACES = {
    interior: "interior-paints",
    exterior: "exterior-paints",
    ceiling: "ceiling-paints",
    terrace: "damp-proof-waterproofing",
    glossy: "glossy-matte-finishes",
    primer: "primers",
    speciality: "speciality-coatings"
  };

  var state = {
    locale: "en",
    open: false,
    loading: false,
    mode: "menu",
    quick: [],
    calc: null,
    catalog: null,
    catalogPromise: null,
    history: [],
    userTurns: 0,
    seq: 0,
    abort: null
  };

  try {
    var storedLocale = window.localStorage.getItem("jsd_store_chat_locale");
    if (storedLocale === "en" || storedLocale === "ta") state.locale = storedLocale;
  } catch (e) {}

  function tr(key, params) {
    var dict = STRINGS[state.locale] || STRINGS.en;
    var template = dict[key] || STRINGS.en[key] || key;
    if (!params) return template;
    return template.replace(/\{(\w+)\}/g, function (_, name) {
      return params[name] === undefined ? "" : String(params[name]);
    });
  }

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined && text !== null) node.textContent = text;
    return node;
  }

  function botAvatar() {
    var span = el("span", "jsd-chat__bot-avatar");
    span.setAttribute("aria-hidden", "true");
    span.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 0 18c1.6 0 3.1-.4 4.4-1.1L21 21l-1.2-4.3A9 9 0 0 0 12 3Z"/><path d="M8 11h8M8 15h5"/></svg>';
    return span;
  }

  function pushHistory(role, content) {
    var text = String(content || "").trim();
    if (!text) return;
    state.history.push({ role: role, content: text.slice(0, 1200) });
    if (state.history.length > 30) state.history = state.history.slice(-30);
  }

  function scrollBottom() {
    var reduce = false;
    try {
      reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    } catch (e) {}
    window.requestAnimationFrame(function () {
      if (!els.body) return;
      els.body.scrollTo({
        top: els.body.scrollHeight,
        behavior: reduce ? "auto" : "smooth"
      });
    });
  }

  function appendNode(node, historyRole, historyText) {
    els.body.appendChild(node);
    if (historyRole && historyText) pushHistory(historyRole, historyText);
    scrollBottom();
  }

  function addUser(text) {
    state.userTurns += 1;
    var row = el("div", "jsd-chat__msg jsd-chat__msg--user");
    var bubble = el("div", "jsd-chat__bubble", text);
    row.appendChild(bubble);
    appendNode(row, "user", text);
  }

  function addBot(text, options) {
    options = options || {};
    var row = el("div", "jsd-chat__msg");
    row.appendChild(botAvatar());
    if (options.node) {
      var wrap = el("div", "jsd-chat__card-wrap");
      wrap.appendChild(options.node);
      row.appendChild(wrap);
    } else {
      row.appendChild(el("div", "jsd-chat__bubble", text));
    }
    appendNode(row, "assistant", options.historyText || text);
  }

  function addTyping() {
    var row = el("div", "jsd-chat__msg");
    row.appendChild(botAvatar());
    var box = el("div", "jsd-chat__typing");
    var dots = el("span", "jsd-chat__typing-dots");
    dots.setAttribute("aria-hidden", "true");
    dots.innerHTML = "<i></i><i></i><i></i>";
    box.appendChild(dots);
    box.appendChild(document.createTextNode(tr("thinkingLabel")));
    row.appendChild(box);
    els.body.appendChild(row);
    scrollBottom();
    return row;
  }

  function removeNode(node) {
    if (node && node.parentNode) node.parentNode.removeChild(node);
  }

  function isExternalUrl(url) {
    if (!url) return false;
    try {
      var parsed = new URL(url, window.location.href);
      return parsed.origin !== window.location.origin;
    } catch (e) {
      return /^https?:/i.test(url);
    }
  }

  function safeHref(url) {
    if (typeof url !== "string") return "#";
    if (/^(https?:|tel:|mailto:|\/|#)/i.test(url)) return url;
    return "#";
  }

  function externalAnchor(label, href, className) {
    var a = el("a", className, label);
    a.href = safeHref(href);
    if (isExternalUrl(a.href)) {
      a.target = "_blank";
      a.rel = "noopener noreferrer";
    }
    return a;
  }

  function whatsappLink(message) {
    var number = String(cfg.whatsapp || "").replace(/\D/g, "");
    if (!number) return cfg.supportUrl || "#";
    return "https://wa.me/" + number + (message ? "?text=" + encodeURIComponent(message) : "");
  }

  function renderQuick() {
    els.quick.innerHTML = "";
    if (!state.quick || !state.quick.length) return;
    els.quick.setAttribute("aria-label", tr("quickLabel"));
    state.quick.forEach(function (item) {
      var label = item.categorySlug
        ? categoryName(state.catalog || {}, item.categorySlug)
        : tr(item.key, item.params);
      if (item.href) {
        var a = externalAnchor(label, item.href, "jsd-chat__pill");
        els.quick.appendChild(a);
        return;
      }
      var btn = el("button", "jsd-chat__pill", label);
      btn.type = "button";
      btn.disabled = state.loading;
      btn.addEventListener("click", function () {
        if (state.loading) return;
        handleAction(item.action, label);
      });
      els.quick.appendChild(btn);
    });
  }

  function setQuick(items) {
    state.quick = items || [];
    renderQuick();
  }

  function mainQuick() {
    return [
      { key: "qrExplore", action: "menu:products" },
      { key: "qrChoose", action: "menu:choose" },
      { key: "qrCalc", action: "menu:calc" },
      { key: "qrTrack", action: "menu:track" },
      { key: "qrShipping", action: "menu:shipping" },
      { key: "qrDealer", action: "menu:dealer" },
      { key: "qrSupport", action: "menu:support" }
    ];
  }

  function updatePlaceholder() {
    var key = "inputPlaceholder";
    if (state.mode === "calc-area") key = "inputPlaceholderArea";
    else if (state.mode === "calc-coats") key = "inputPlaceholderCoats";
    else if (state.mode === "calc-coverage") key = "inputPlaceholderCoverage";
    els.input.placeholder = tr(key);
    els.inputLabel.textContent = tr(key);
    els.input.setAttribute("aria-label", tr(key));
  }

  function updateFormState() {
    els.input.disabled = state.loading;
    els.send.disabled = state.loading || !els.input.value.trim();
    root.classList.toggle("is-loading", state.loading);
    els.body.setAttribute("aria-busy", state.loading ? "true" : "false");
    renderQuick();
  }

  function refreshStaticText() {
    els.launcherText.textContent = tr("launcher");
    els.launcher.setAttribute("aria-label", tr("openLabel"));
    els.title.textContent = tr("appTitle");
    els.subtitle.textContent = tr("appSubtitle");
    els.restart.setAttribute("aria-label", tr("restartLabel"));
    els.restart.title = tr("restartLabel");
    els.minimize.setAttribute("aria-label", tr("minimizeLabel"));
    els.minimize.title = tr("minimizeLabel");
    els.close.setAttribute("aria-label", tr("closeLabel"));
    els.close.title = tr("closeLabel");
    els.languageLabel.textContent = tr("languageLabel");
    els.notice.textContent = tr("notice");
    els.send.setAttribute("aria-label", tr("sendLabel"));
    root.lang = state.locale === "ta" ? "ta-IN" : "en-IN";
    root.classList.toggle("is-ta", state.locale === "ta");
    els.localeButtons.forEach(function (button) {
      button.setAttribute("aria-pressed", button.getAttribute("data-chat-locale") === state.locale ? "true" : "false");
    });
    updatePlaceholder();
    renderQuick();
  }

  function setLocale(next) {
    if (next !== "en" && next !== "ta") return;
    state.locale = next;
    try {
      window.localStorage.setItem("jsd_store_chat_locale", next);
    } catch (e) {}
    refreshStaticText();
    if (state.userTurns === 0) {
      els.body.innerHTML = "";
      state.history = [];
      state.mode = "menu";
      state.calc = null;
      addBot(tr("welcome"));
      setQuick(mainQuick());
      updatePlaceholder();
    }
  }

  function showMenu(promptKey) {
    state.mode = "menu";
    state.calc = null;
    setQuick(mainQuick());
    updatePlaceholder();
    if (promptKey) addBot(tr(promptKey));
  }

  function closePanel() {
    state.open = false;
    root.classList.remove("is-open");
    els.panel.hidden = true;
  }

  function openPanel() {
    state.open = true;
    root.classList.add("is-open");
    els.panel.hidden = false;
    window.requestAnimationFrame(function () {
      try {
        els.panel.focus({ preventScroll: true });
      } catch (e) {}
    });
  }

  function resetConversation() {
    if (state.abort) {
      try {
        state.abort.abort();
      } catch (e) {}
    }
    state.abort = null;
    state.seq += 1;
    state.loading = false;
    state.mode = "menu";
    state.calc = null;
    state.history = [];
    state.userTurns = 0;
    els.body.innerHTML = "";
    els.input.value = "";
    updateFormState();
    addBot(tr("welcome"));
    setQuick(mainQuick());
    updatePlaceholder();
  }

  /* ------------------------------------------------------------------
   * Catalog (live WooCommerce data)
   * ------------------------------------------------------------------ */
  function getCatalog() {
    if (state.catalog) return Promise.resolve(state.catalog);
    if (state.catalogPromise) return state.catalogPromise;
    state.catalogPromise = fetch(cfg.catalogUrl || "/wp-json/jsd/v1/catalog", {
      method: "GET",
      headers: { Accept: "application/json" },
      credentials: "same-origin"
    })
      .then(function (response) {
        if (!response.ok) throw new Error("catalog");
        return response.json();
      })
      .then(function (data) {
        if (!data || !Array.isArray(data.products) || !data.products.length) {
          throw new Error("catalog-empty");
        }
        state.catalog = data;
        state.catalogPromise = null;
        return data;
      })
      .catch(function () {
        state.catalogPromise = null;
        return null;
      });
    return state.catalogPromise;
  }

  function withCatalog(fn) {
    getCatalog().then(function (catalog) {
      if (!catalog) {
        addBot(tr("catalogUnavailable"));
        showMenu();
        return;
      }
      fn(catalog);
    });
  }

  function categoryName(catalog, slug) {
    var translated = CATEGORY_NAMES[slug] && CATEGORY_NAMES[slug][state.locale];
    if (translated) return translated;
    var couple = (catalog.categories || []).filter(function (category) {
      return category.slug === slug;
    })[0];
    return couple ? couple.name : slug;
  }

  function productsInCategory(catalog, slug) {
    var category = (catalog.categories || []).filter(function (item) {
      return item.slug === slug;
    })[0];
    var name = category ? category.name : slug;
    return (catalog.products || []).filter(function (product) {
      if (Array.isArray(product.categorySlugs) && product.categorySlugs.indexOf(slug) !== -1) return true;
      return Array.isArray(product.categories) && product.categories.indexOf(name) !== -1;
    });
  }

  function findProduct(catalog, slug) {
    var list = catalog.products || [];
    for (var i = 0; i < list.length; i += 1) {
      if (list[i].slug === slug) return list[i];
    }
    return null;
  }

  function formatPrice(value) {
    if (value === null || value === undefined || isNaN(Number(value))) return tr("priceOnRequest");
    try {
      return "₹" + new Intl.NumberFormat("en-IN", { maximumFractionDigits: 0 }).format(Number(value));
    } catch (e) {
      return "₹" + Number(value).toFixed(0);
    }
  }

  function lowestPrice(product) {
    var prices = (product.packs || [])
      .map(function (pack) {
        return typeof pack.price === "number" ? pack.price : null;
      })
      .filter(function (price) {
        return price !== null && price >= 0;
      });
    if (!prices.length) return null;
    return Math.min.apply(Math, prices);
  }

  function productCategoryLabel(catalog, product) {
    var slug = (product.categorySlugs || [])[0];
    if (slug) return categoryName(catalog, slug);
    return (product.categories || [])[0] || "";
  }

  function productCard(catalog, product) {
    var card = el("div", "jsd-chat__product-card");
    card.appendChild(el("div", "jsd-chat__product-card-bar"));
    var body = el("div", "jsd-chat__product-card-body");
    body.appendChild(el("div", "jsd-chat__product-cat", productCategoryLabel(catalog, product)));
    body.appendChild(el("h3", "jsd-chat__product-name", product.name));
    if (product.summary) body.appendChild(el("p", "jsd-chat__product-summary", product.summary));
    body.appendChild(el("p", "jsd-chat__pack-label", tr("productPacksLabel")));

    var packs = el("div", "jsd-chat__packs");
    (product.packs || []).forEach(function (pack) {
      var chip = el("span", "jsd-chat__pack" + (pack.inStock ? "" : " is-oos"));
      chip.appendChild(document.createTextNode(pack.size + " · "));
      chip.appendChild(el("strong", "", pack.purchasable && typeof pack.price === "number" ? formatPrice(pack.price) : tr("priceOnRequest")));
      if (!pack.inStock) {
        chip.appendChild(document.createTextNode(" · " + tr("outOfStockLabel")));
      }
      packs.appendChild(chip);
    });
    body.appendChild(packs);

    var stockText = product.inStock ? tr("inStockLabel") : tr("outOfStockLabel");
    if (product.availability) {
      body.appendChild(el("p", "jsd-chat__product-summary", stockText + " · " + product.availability));
    }

    var actions = el("div", "jsd-chat__card-actions");
    var view = externalAnchor(tr("viewProduct"), product.url, "jsd-chat__btn");
    actions.appendChild(view);
    var wa = externalAnchor(
      tr("enquireWhatsApp"),
      whatsappLink("Hello JSD Paints, I would like to enquire about " + product.name + ". Please share current price and availability."),
      "jsd-chat__btn jsd-chat__btn--soft"
    );
    actions.appendChild(wa);
    body.appendChild(actions);
    card.appendChild(body);
    return card;
  }

  function productHistoryText(product) {
    var packs = (product.packs || [])
      .map(function (pack) {
        return pack.size + ": " + (typeof pack.price === "number" ? formatPrice(pack.price) : tr("priceOnRequest")) + ", " + (pack.inStock ? tr("inStockLabel") : tr("outOfStockLabel"));
      })
      .join(" | ");
    return "Product: " + product.name + " | " + (product.summary || "") + " | Packs: " + packs;
  }

  function addBotProduct(catalog, product) {
    addBot("", { node: productCard(catalog, product), historyText: productHistoryText(product) });
  }

  function addBotProducts(catalog, products) {
    if (!products.length) {
      addBot(tr("fallbackGeneric"));
      return;
    }
    var wrap = el("div", "jsd-chat__products");
    products.forEach(function (product) {
      var meta = (product.packs || []).length;
      var from = lowestPrice(product);
      var btn = el("button", "jsd-chat__product-row");
      btn.type = "button";
      var textWrap = el("span");
      textWrap.appendChild(el("strong", "", product.name));
      textWrap.appendChild(
        el(
          "small",
          "",
          from === null
            ? tr("productMetaRequest", { packs: meta })
            : tr("productMeta", { packs: meta, price: formatPrice(from) }) +
                " · " +
                (product.inStock ? tr("inStockLabel") : tr("outOfStockLabel"))
        )
      );
      btn.appendChild(textWrap);
      btn.appendChild(el("span", "jsd-chat__row-arrow", "↗"));
      btn.addEventListener("click", function () {
        if (state.loading) return;
        handleAction("product:" + product.slug, product.name);
      });
      wrap.appendChild(btn);
    });
    var summary = "Products: " + products.map(function (product) { return product.name; }).join(", ");
    addBot("", { node: wrap, historyText: summary });
  }

  function addBotLinks(links) {
    var wrap = el("div", "jsd-chat__products");
    links.forEach(function (link) {
      var a = externalAnchor("", link.href, "jsd-chat__link-row");
      var span = el("span");
      span.appendChild(el("strong", "", link.label));
      if (link.note) span.appendChild(el("small", "", link.note));
      a.appendChild(span);
      a.appendChild(el("span", "jsd-chat__row-arrow", isExternalUrl(a.href) ? "↗" : "›"));
      wrap.appendChild(a);
    });
    var text = links.map(function (link) { return link.label; }).join("; ");
    addBot("", { node: wrap, historyText: text });
  }

  function addBotSupport() {
    var wrap = el("div", "jsd-chat__support");

    var wa = externalAnchor(
      tr("qrAskWhatsapp") + " · " + (cfg.whatsappDisplay || cfg.phone || ""),
      whatsappLink("Hello JSD Paints, I would like to speak with the team about your products."),
      "jsd-chat__btn jsd-chat__btn--wa"
    );
    wrap.appendChild(wa);

    var list = el("ul", "jsd-chat__support-list");
    [cfg.phone, cfg.phoneSecondary].filter(Boolean).forEach(function (phone) {
      var li = el("li");
      var a = externalAnchor(phone, "tel:" + String(phone).replace(/[^0-9+]/g, ""), "");
      li.appendChild(a);
      list.appendChild(li);
    });
    wrap.appendChild(list);

    var links = el("div", "jsd-chat__products");
    [
      { label: tr("linkContact"), href: cfg.contactUrl },
      { label: tr("linkShipping"), href: cfg.shippingUrl },
      { label: tr("linkRefund"), href: cfg.refundUrl },
      { label: tr("linkFaqs"), href: cfg.faqUrl }
    ].forEach(function (link) {
      var a = externalAnchor("", link.href, "jsd-chat__link-row");
      var span = el("span");
      span.appendChild(el("strong", "", link.label));
      a.appendChild(span);
      a.appendChild(el("span", "jsd-chat__row-arrow", isExternalUrl(a.href) ? "↗" : "›"));
      links.appendChild(a);
    });
    wrap.appendChild(links);

    addBot("", { node: wrap, historyText: "Contact options: WhatsApp, phone, contact page, shipping and return policies." });
  }

  /* ------------------------------------------------------------------
   * Calculator (local, pack-label coverage based)
   * ------------------------------------------------------------------ */
  var CALC_SURFACES = ["interior", "exterior", "ceiling", "terrace", "primer"];
  var SURFACE_KEYS = {
    interior: "surfaceInterior",
    exterior: "surfaceExterior",
    ceiling: "surfaceCeiling",
    terrace: "surfaceTerrace",
    glossy: "surfaceGlossy",
    primer: "surfacePrimer",
    speciality: "surfaceSpeciality"
  };

  function surfaceQuick() {
    return CALC_SURFACES.map(function (surface) {
      return { key: SURFACE_KEYS[surface], action: "calc:surface:" + surface };
    }).concat([{ key: "qrMainMenu", action: "menu:home" }]);
  }

  function startCalc() {
    state.calc = {};
    state.mode = "calc-surface";
    addBot(tr("calcIntro"));
    setQuick(surfaceQuick());
    updatePlaceholder();
  }

  function askCalcArea(surface) {
    state.calc = { surface: surface };
    state.mode = "calc-area";
    addBot(tr("calcAskArea"));
    setQuick([
      { key: "qrArea300", action: "calc:area:300" },
      { key: "qrArea600", action: "calc:area:600" },
      { key: "qrArea1000", action: "calc:area:1000" },
      { key: "qrMainMenu", action: "menu:home" }
    ]);
    updatePlaceholder();
    try {
      els.input.focus();
    } catch (e) {}
  }

  function parseNumber(text) {
    var cleaned = String(text || "").replace(/,/g, "");
    var match = cleaned.match(/-?\d+(?:\.\d+)?/);
    if (!match) return null;
    var value = Number(match[0]);
    return isFinite(value) ? value : null;
  }

  function roundOne(value) {
    return Math.round(value * 10) / 10;
  }

  function formatCount(value) {
    try {
      return new Intl.NumberFormat("en-IN", { maximumFractionDigits: 1 }).format(value);
    } catch (e) {
      return String(value);
    }
  }

  function askCalcCoats(area) {
    state.calc.area = area;
    state.mode = "calc-coats";
    addBot(tr("calcAskCoats"));
    setQuick([
      { key: "qrCoat1", action: "calc:coats:1" },
      { key: "qrCoat2", action: "calc:coats:2" },
      { key: "qrCoat3", action: "calc:coats:3" },
      { key: "qrMainMenu", action: "menu:home" }
    ]);
    updatePlaceholder();
  }

  function askCalcCoverage(coats) {
    state.calc.coats = coats;
    state.mode = "calc-coverage";
    addBot(tr("calcAskCoverage"));
    setQuick([
      { key: "qrNoCoverage", action: "calc:nocoverage" },
      { key: "qrMainMenu", action: "menu:home" }
    ]);
    updatePlaceholder();
  }

  function finishCalc(coverage) {
    var calc = state.calc || {};
    var baseExact = (calc.area * calc.coats) / coverage;
    var totalExact = baseExact * 1.1;
    var base = roundOne(baseExact);
    var total = roundOne(totalExact);
    state.calc = null;
    state.mode = "calc-result";
    addBot(
      tr("calcResult", {
        area: formatCount(calc.area),
        coats: calc.coats,
        coverage: formatCount(coverage),
        base: formatCount(base),
        total: formatCount(total)
      }) + "\n\n" + tr("calcResultNote")
    );

    var categorySlug = SURFACES[calc.surface] || "interior-paints";
    var waMessage =
      "Hello JSD Paints, I estimated my paint requirement using the coverage on my pack label. Surface: " +
      calc.surface +
      "; Area: " +
      calc.area +
      " sq ft; Coats: " +
      calc.coats +
      "; Label coverage: " +
      coverage +
      " sq ft/L; Estimated requirement: " +
      total +
      " L (including ~10% wastage allowance). Please confirm the right product and packs.";

    var resultQuick = [
      { categorySlug: categorySlug, action: "cat:" + categorySlug },
      { key: "qrAskWhatsapp", href: whatsappLink(waMessage) },
      { key: "qrCalcAgain", action: "menu:calc" },
      { key: "qrMainMenu", action: "menu:home" }
    ];
    setQuick(resultQuick);
    updatePlaceholder();

    getCatalog().then(function (catalog) {
      if (!catalog) return;
      var products = productsInCategory(catalog, categorySlug);
      var sizes = [];
      products.forEach(function (product) {
        (product.packs || []).forEach(function (pack) {
          if (pack.size && sizes.indexOf(pack.size) === -1) sizes.push(pack.size);
        });
      });
      if (sizes.length) {
        addBot(tr("calcPacks", { category: categoryName(catalog, categorySlug), packs: sizes.join(", ") }));
      }
    });
  }

  function submitCalcInput(value) {
    if (state.mode === "calc-area") {
      var area = parseNumber(value);
      if (area === null || area <= 0 || area > 1000000) {
        addBot(tr("calcInvalidArea"));
        return true;
      }
      askCalcCoats(area);
      return true;
    }
    if (state.mode === "calc-coats") {
      var coats = parseNumber(value);
      if (coats === null || Math.floor(coats) !== coats || coats < 1 || coats > 10) {
        addBot(tr("calcInvalidCoats"));
        return true;
      }
      askCalcCoverage(coats);
      return true;
    }
    if (state.mode === "calc-coverage") {
      if (/don'?t know|do not know|not sure|no idea|தெரியாது|தெரியவில்லை/i.test(value)) {
        addBot(tr("calcNoCoverage"));
        return true;
      }
      var coverage = parseNumber(value);
      if (coverage === null || coverage <= 0 || coverage > 10000) {
        addBot(tr("calcInvalidCoverage"));
        return true;
      }
      finishCalc(coverage);
      return true;
    }
    return false;
  }

  /* ------------------------------------------------------------------
   * Local fallback helpers
   * ------------------------------------------------------------------ */
  function localSmallTalk(value) {
    var text = String(value || "").trim();
    if (/^(hi+|hii+|hello+|hey+|hlo|vanakkam|vanakam|namaste|namaskar|good\s+(morning|afternoon|evening)|வணக்கம்)[\s!,.?]*$/i.test(text)) {
      addBot(tr("greet"));
      showMenu();
      return true;
    }
    if (/^(thanks?|thank\s+you|thanku|nandri|nanri|நன்றி|ok(ay)?|great|nice|super)[\s!,.?]*$/i.test(text)) {
      addBot(tr("thanks"));
      showMenu();
      return true;
    }
    if (/^(bye+|goodbye|see\s+you|வணக்கம்\s*வைக்கிறேன்)[\s!,.?]*$/i.test(text)) {
      addBot(tr("bye"));
      showMenu();
      return true;
    }
    if (/^(menu|home|main\s+menu|start|restart|முகப்பு|மெனு)[\s!,.?]*$/i.test(text)) {
      addBot(tr("welcomeBack"));
      showMenu();
      return true;
    }
    return false;
  }

  function localFaq(value) {
    var text = String(value || "");
    if (/\b(track|tracking|order\s+status|where\s+is\s+my\s+order|order\s+number)\b|ஆர்டர்.*(டிராக்|நிலை)|டிராக்|டிராக்கிங்/i.test(text)) {
      addBot(tr("faqTracking"));
      addBotLinks([
        { label: tr("linkTrack"), href: cfg.trackingUrl },
        { label: tr("linkAccount"), href: cfg.accountUrl }
      ]);
      showMenu();
      return true;
    }
    if (/\b(return|refund|replace(?:ment)?|damaged|leak(?:ing|age)?|wrong\s+(item|product)|cancel(?:lation)?)\b|ரிட்டர்ன்|திரும்ப|ரீஃபண்ட்|கேன்சல்/i.test(text)) {
      addBot(tr("faqReturns", { url: cfg.refundUrl }));
      addBotLinks([{ label: tr("linkRefund"), href: cfg.refundUrl }]);
      showMenu();
      return true;
    }
    if (/\b(payment|payment\s+methods?|pay|upi|razorpay|debit\s+card|credit\s+card|net\s*banking|cash\s+on\s+delivery|\bcod\b)\b|பணம்\s*செலுத்த|கார்டு|UPI|பேமெண்ட்/i.test(text)) {
      addBot(tr("faqPayment"));
      showMenu();
      return true;
    }
    if (/\b(shipping|delivery|deliver|dispatch|courier|pin\s*code|pincode|shipping\s+charge|delivery\s+charge)\b|ஷிப்பிங்|டெலிவரி|விநியோக|அனுப்ப|பின்\s*கோட்/i.test(text)) {
      addBot(tr("faqShipping", { url: cfg.shippingUrl }));
      addBotLinks([{ label: tr("linkShipping"), href: cfg.shippingUrl }]);
      showMenu();
      return true;
    }
    if (/\b(warranty|guarantee)\b|உத்தரவாத|வாரண்டி/i.test(text)) {
      addBot(tr("faqWarranty"));
      showMenu();
      return true;
    }
    if (/\b(coverage|drying\s*time|drying|per\s+litre|per\s+liter)\b|கவரேஜ்|உலரும்\s*நேரம்|உலர/i.test(text)) {
      addBot(tr("faqCoverage"));
      showMenu();
      return true;
    }
    if (/\b(contact|phone|whatsapp|address|location|where\s+.*(shop|store|located|office)|opening\s+hours|business\s+hours)\b|தொடர்பு|முகவரி|எங்கே/i.test(text)) {
      addBot(tr("faqContact", {
        whatsapp: cfg.whatsappDisplay || cfg.phone || "",
        phone: cfg.phone || "",
        address: cfg.address || "",
        url: cfg.contactUrl || ""
      }));
      showMenu();
      return true;
    }
    return false;
  }

  function searchProducts(catalog, text) {
    var stop = ["paint", "paints", "jsd", "product", "products", "price", "cost", "need", "want", "show", "the", "and", "with", "for"];
    var tokens = String(text || "")
      .toLowerCase()
      .replace(/[^\p{L}\p{N}\s-]/gu, " ")
      .split(/\s+/)
      .filter(function (token) {
        return token.length >= 3 && stop.indexOf(token) === -1;
      });
    if (!tokens.length) return [];
    var scored = (catalog.products || [])
      .map(function (product, index) {
        var haystack = [product.name, product.slug, product.summary || "", (product.categories || []).join(" ")].join(" ").toLowerCase();
        var score = 0;
        tokens.forEach(function (token) {
          if (haystack.indexOf(token) !== -1) score += 1;
        });
        return { product: product, score: score, index: index };
      })
      .filter(function (item) {
        return item.score > 0;
      })
      .sort(function (a, b) {
        return b.score - a.score || a.index - b.index;
      });
    return scored.map(function (item) {
      return item.product;
    });
  }

  function localFallbackReply(value) {
    addBot(tr("fallbackNotice"));
    if (localFaq(value)) return;
    withCatalog(function (catalog) {
      var matches = searchProducts(catalog, value);
      if (matches.length) {
        addBot(tr("searchIntro"));
        addBotProducts(catalog, matches.slice(0, 5));
        state.mode = "recommend";
        setQuick([
          { key: "qrExplore", action: "menu:products" },
          { key: "qrAskWhatsapp", href: whatsappLink("Hello JSD Paints, I need help choosing a product.") },
          { key: "qrMainMenu", action: "menu:home" }
        ]);
        return;
      }
      addBot(tr("fallbackGeneric"));
      setQuick([
        { key: "qrAskWhatsapp", href: whatsappLink("Hello JSD Paints, I need help.") },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
    });
  }

  /* ------------------------------------------------------------------
   * AI request
   * ------------------------------------------------------------------ */
  function visitorId() {
    try {
      var key = "jsd_chat_visitor";
      var existing = window.localStorage.getItem(key);
      if (existing && /^[A-Za-z0-9_-]{8,64}$/.test(existing)) return existing;
      var generated =
        typeof crypto !== "undefined" && typeof crypto.randomUUID === "function"
          ? crypto.randomUUID().replace(/-/g, "")
          : Date.now().toString(36) + Math.random().toString(36).slice(2);
      var id = generated.slice(0, 32);
      window.localStorage.setItem(key, id);
      return id;
    } catch (e) {
      return "guest" + Date.now().toString(36);
    }
  }

  function sendAi(value, historySnapshot) {
    state.loading = true;
    updateFormState();
    var typing = addTyping();
    var controller = new AbortController();
    state.abort = controller;
    state.seq += 1;
    var seq = state.seq;
    var timeout = window.setTimeout(function () {
      try {
        controller.abort();
      } catch (e) {}
    }, 20000);

    fetch(cfg.aiEndpoint, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "x-jsd-visitor": visitorId()
      },
      body: JSON.stringify({
        message: value,
        history: historySnapshot,
        locale: state.locale,
        site: "store"
      }),
      signal: controller.signal
    })
      .then(function (response) {
        return response
          .json()
          .catch(function () {
            return null;
          })
          .then(function (data) {
            return { response: response, data: data };
          });
      })
      .then(function (result) {
        if (seq !== state.seq) return;
        removeNode(typing);
        var data = result.data;
        if (result.response.ok && data && data.ok && typeof data.reply === "string" && data.reply.trim()) {
          addBot(data.reply.trim());
          showMenu();
          return;
        }
        if (data && typeof data.message === "string" && data.message.trim()) {
          addBot(data.message.trim());
          showMenu();
          return;
        }
        localFallbackReply(value);
      })
      .catch(function () {
        if (seq !== state.seq) return;
        removeNode(typing);
        localFallbackReply(value);
      })
      .then(function () {
        window.clearTimeout(timeout);
        if (seq === state.seq) {
          state.loading = false;
          state.abort = null;
          updateFormState();
        }
      });
  }

  /* ------------------------------------------------------------------
   * Actions
   * ------------------------------------------------------------------ */
  function handleAction(action, label) {
    if (state.loading) return;
    addUser(label);

    if (action === "menu:home") {
      addBot(tr("welcomeBack"));
      showMenu();
      return;
    }
    if (action === "menu:products") {
      addBot(tr("productsIntro"));
      state.mode = "categories";
      withCatalog(function (catalog) {
        var items = (catalog.categories || []).filter(function (category) {
          return productsInCategory(catalog, category.slug).length > 0;
        });
        setQuick(
          items
            .map(function (category) {
              return { categorySlug: category.slug, action: "cat:" + category.slug };
            })
            .concat([{ key: "qrMainMenu", action: "menu:home" }])
        );
      });
      return;
    }
    if (action.indexOf("cat:") === 0) {
      var catSlug = action.slice(4);
      withCatalog(function (catalog) {
        var products = productsInCategory(catalog, catSlug);
        addBot(tr("categoryIntro", { category: categoryName(catalog, catSlug) }));
        addBotProducts(catalog, products);
        state.mode = "category";
        setQuick([
          { key: "qrBack", action: "menu:products" },
          { key: "qrMainMenu", action: "menu:home" }
        ]);
      });
      return;
    }
    if (action.indexOf("product:") === 0) {
      var slug = action.slice(8);
      withCatalog(function (catalog) {
        var product = findProduct(catalog, slug);
        if (!product) {
          addBot(tr("fallbackGeneric"));
          showMenu();
          return;
        }
        addBotProduct(catalog, product);
        state.mode = "product";
        var productCatSlug = (product.categorySlugs || [])[0];
        if (productCatSlug) {
          setQuick([
            {
              key: "moreInCategory",
              params: { category: categoryName(catalog, productCatSlug) },
              action: "cat:" + productCatSlug
            },
            { key: "qrBack", action: "menu:products" },
            { key: "qrMainMenu", action: "menu:home" }
          ]);
        } else {
          setQuick([
            { key: "qrBack", action: "menu:products" },
            { key: "qrMainMenu", action: "menu:home" }
          ]);
        }
      });
      return;
    }
    if (action === "menu:choose") {
      state.mode = "choose";
      addBot(tr("chooseIntro"));
      setQuick([
        { key: "surfaceInterior", action: "choose:interior" },
        { key: "surfaceExterior", action: "choose:exterior" },
        { key: "surfaceCeiling", action: "choose:ceiling" },
        { key: "surfaceTerrace", action: "choose:terrace" },
        { key: "surfaceGlossy", action: "choose:glossy" },
        { key: "surfacePrimer", action: "choose:primer" },
        { key: "surfaceSpeciality", action: "choose:speciality" },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
      return;
    }
    if (action.indexOf("choose:") === 0) {
      var surface = action.slice(7);
      var categorySlug = SURFACES[surface];
      if (!categorySlug) {
        showMenu();
        return;
      }
      withCatalog(function (catalog) {
        var products = productsInCategory(catalog, categorySlug);
        addBot(tr("recommendIntro"));
        addBotProducts(catalog, products);
        state.mode = "recommend";
        setQuick([
          {
            key: "qrViewCategory",
            params: { category: categoryName(catalog, categorySlug) },
            action: "cat:" + categorySlug
          },
          { key: "qrAskWhatsapp", href: whatsappLink("Hello JSD Paints, I need help choosing a product.") },
          { key: "qrMainMenu", action: "menu:home" }
        ]);
      });
      return;
    }
    if (action === "menu:calc") {
      startCalc();
      return;
    }
    if (action.indexOf("calc:surface:") === 0) {
      var calcSurface = action.slice("calc:surface:".length);
      if (CALC_SURFACES.indexOf(calcSurface) === -1) {
        showMenu();
        return;
      }
      askCalcArea(calcSurface);
      return;
    }
    if (action.indexOf("calc:area:") === 0) {
      var areaValue = parseNumber(action.slice("calc:area:".length));
      if (areaValue === null || areaValue <= 0 || areaValue > 1000000) {
        addBot(tr("calcInvalidArea"));
        return;
      }
      askCalcCoats(areaValue);
      return;
    }
    if (action.indexOf("calc:coats:") === 0) {
      var coatsValue = parseNumber(action.slice("calc:coats:".length));
      if (coatsValue === null || Math.floor(coatsValue) !== coatsValue || coatsValue < 1 || coatsValue > 10) {
        addBot(tr("calcInvalidCoats"));
        return;
      }
      askCalcCoverage(coatsValue);
      return;
    }
    if (action === "calc:nocoverage") {
      addBot(tr("calcNoCoverage"));
      return;
    }
    if (action === "menu:track") {
      state.mode = "track";
      addBot(tr("trackIntro"));
      addBotLinks([
        { label: tr("linkTrack"), href: cfg.trackingUrl },
        { label: tr("linkAccount"), href: cfg.accountUrl },
        { label: tr("linkContact"), href: cfg.contactUrl }
      ]);
      setQuick([
        { key: "qrSupport", action: "menu:support" },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
      return;
    }
    if (action === "menu:shipping") {
      state.mode = "shipping";
      addBot(tr("shippingIntro"));
      addBotLinks([
        { label: tr("linkShipping"), href: cfg.shippingUrl },
        { label: tr("linkRefund"), href: cfg.refundUrl },
        { label: tr("linkFaqs"), href: cfg.faqUrl }
      ]);
      setQuick([
        { key: "qrSupport", action: "menu:support" },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
      return;
    }
    if (action === "menu:dealer") {
      state.mode = "dealer";
      addBot(tr("dealerIntro"));
      addBotLinks([
        { label: tr("linkDealerForm"), href: cfg.dealerUrl || "https://jsdpaints.com/business-opportunities#dealers" },
        { label: tr("linkBusinessPlans"), href: cfg.businessPlansUrl || "https://jsdpaints.com/business-opportunities" }
      ]);
      setQuick([
        { key: "qrAskWhatsapp", href: whatsappLink("Hello JSD Paints, I would like to discuss a dealer / distributor enquiry.") },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
      return;
    }
    if (action === "menu:support") {
      state.mode = "support";
      addBot(tr("supportIntro"));
      addBotSupport();
      setQuick([
        { key: "qrDealer", action: "menu:dealer" },
        { key: "qrMainMenu", action: "menu:home" }
      ]);
      return;
    }
    showMenu();
  }

  /* ------------------------------------------------------------------
   * Form / events
   * ------------------------------------------------------------------ */
  els.form.addEventListener("submit", function (event) {
    event.preventDefault();
    if (state.loading) return;
    var value = els.input.value.trim();
    if (!value) return;
    var historySnapshot = state.history.slice(-6).map(function (item) {
      return { role: item.role, content: item.content };
    });
    els.input.value = "";
    updateFormState();
    addUser(value);

    if (localSmallTalk(value)) return;

    if (state.mode && state.mode.indexOf("calc-") === 0) {
      if (submitCalcInput(value)) return;
      state.calc = null;
    }

    sendAi(value, historySnapshot);
  });

  els.input.addEventListener("input", updateFormState);

  els.localeButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      setLocale(button.getAttribute("data-chat-locale"));
    });
  });

  els.launcher.addEventListener("click", openPanel);
  els.minimize.addEventListener("click", function () {
    closePanel();
    try {
      els.launcher.focus({ preventScroll: true });
    } catch (e) {}
  });
  els.close.addEventListener("click", function () {
    closePanel();
    resetConversation();
    try {
      els.launcher.focus({ preventScroll: true });
    } catch (e) {}
  });
  els.restart.addEventListener("click", function () {
    resetConversation();
    try {
      els.panel.focus({ preventScroll: true });
    } catch (e) {}
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && state.open) {
      closePanel();
      try {
        els.launcher.focus({ preventScroll: true });
      } catch (e) {}
    }
  });

  refreshStaticText();
  addBot(tr("welcome"));
  setQuick(mainQuick());
  updateFormState();
})();
