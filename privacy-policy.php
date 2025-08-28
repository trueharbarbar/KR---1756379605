<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="서울게임스튜디오 주식회사 - 모바일 액션 게임 개발 전문 스튜디오. iOS 및 Android용 혁신적인 게임을 만듭니다.">
    <meta name="keywords" content="모바일 게임, 액션 게임, 게임 개발, iOS 게임, Android 게임, 서울 게임 스튜디오, 게임 디자인, 게임 프로그래밍, 한국 게임">
    <title>서울게임스튜디오 주식회사 | 모바일 액션 게임 개발 전문</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "서울게임스튜디오 주식회사",
      "url": "#",
      "logo": "resources/pictures/logo.png",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+82 (2) 6000-1234",
        "contactType": "customer service",
        "email": "info@seoulgamestudio.kr"
      },
      "sameAs": [
        "https://www.facebook.com/seoulgamestudio",
        "https://www.instagram.com/seoulgamestudio",
        "https://twitter.com/seoulgamestudio",
        "https://www.linkedin.com/company/seoulgamestudio"
      ]
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "서울게임스튜디오 주식회사",
      "image": "resources/pictures/uploads/While_Streaming_Of_Pc_Is_Virtual_Shooter_Simulation_Woman_Vr_On_Online_First_Gamer_Girl_While_Multiplayer_Action_Playing_Uses_Person_Gaming_Static_Fighting_Shot.jpg",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "서울특별시 강남구 테헤란로 427, 위워크타워 10층, 우편번호 06159, 대한민국",
        "addressLocality": "서울",
        "addressRegion": "KR",
        "postalCode": "03159",
        "addressCountry": "대한민국"
      },
      "telephone": "+82 (2) 6000-1234",
      "email": "info@seoulgamestudio.kr",
      "url": "#",
      "priceRange": "$"
    }
    </script>
<link rel="stylesheet" href="resources/base.css">
<link rel="icon" type="image/png" href="resources/pictures/favicon.png">
</head>
<body class="bg-[#1a1a2e] text-[#e0e0e0] antialiased">

    <!-- Cookie Banner -->
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-[#2e2e4a] text-white text-sm p-3 z-50 flex items-center justify-between shadow-lg hidden">
        <p class="mr-4">저희 웹사이트는 더 나은 경험을 위해 쿠키를 사용합니다. <a href="cookie-statement.php" class="text-[#00bcd4] hover:underline">쿠키 정책</a>을 확인하세요.</p>
        <div class="flex space-x-2">
            <button id="accept-all-cookies" class="bg-[#e94560] hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-xs">모두 수락</button>
            <button id="customize-cookies" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-1 px-3 rounded text-xs">설정</button>
        </div>
    </div>

    <!-- Cookie Settings Modal -->
    <div id="cookie-settings-modal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-[60] hidden">
        <div class="bg-[#1a1a2e] p-8 rounded-lg shadow-xl max-w-md w-full text-white">
            <h3 class="text-2xl font-bold mb-4 text-[#00bcd4]">쿠키 설정</h3>
            <p class="mb-6 text-gray-100">귀하의 개인 정보는 중요합니다. 어떤 유형의 쿠키를 허용할지 선택해주세요.</p>

            <div class="mb-4">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" id="essential-cookies" checked disabled class="form-checkbox h-5 w-5 text-[#e94560] rounded">
                    <span class="text-lg font-medium">필수 쿠키 <span class="text-gray-200 text-sm">(항상 활성화)</span></span>
                </label>
                <p class="text-gray-200 text-sm ml-8 mt-1">웹사이트의 기본 기능과 보안을 위해 필요합니다.</p>
            </div>

            <div class="mb-4">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" id="analytics-cookies" class="form-checkbox h-5 w-5 text-[#e94560] rounded">
                    <span class="text-lg font-medium">분석 쿠키</span>
                </label>
                <p class="text-gray-200 text-sm ml-8 mt-1">웹사이트 사용 방식을 이해하여 개선하는 데 도움이 됩니다.</p>
            </div>

            <div class="mb-6">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" id="marketing-cookies" class="form-checkbox h-5 w-5 text-[#e94560] rounded">
                    <span class="text-lg font-medium">마케팅 쿠키</span>
                </label>
                <p class="text-gray-200 text-sm ml-8 mt-1">귀하의 관심사에 맞는 광고를 표시하는 데 사용됩니다.</p>
            </div>

            <div class="flex justify-end space-x-4">
                <button id="save-cookie-preferences" class="bg-[#00bcd4] hover:bg-cyan-700 text-white font-bold py-2 px-6 rounded-lg text-lg transition-colors duration-300">선택 저장</button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-[#2e2e4a] text-white p-4 shadow-md sticky top-0 z-40">
        <div class="container mx-auto flex flex-wrap gap-8 justify-between items-center">
            <a href="./" class="text-2xl font-bold text-white hover:text-[#e94560] transition-colors duration-300">
                <img src="resources/pictures/logo.png" alt="서울게임스튜디오 로고" class="h-10 inline-block mr-2">
                서울게임스튜디오
            </a>
            <nav>
                <ul class="flex flex-wrap space-x-6">
                    <li><a href="#hero" class="hover:text-[#00bcd4] transition-colors duration-300">홈</a></li>
                    <li><a href="#about" class="hover:text-[#00bcd4] transition-colors duration-300">소개</a></li>
                    <li><a href="#services" class="hover:text-[#00bcd4] transition-colors duration-300">서비스</a></li>
                    <li><a href="#portfolio" class="hover:text-[#00bcd4] transition-colors duration-300">포트폴리오</a></li>
                    <li><a href="#team" class="hover:text-[#00bcd4] transition-colors duration-300">팀</a></li>
                    <li><a href="#contact" class="hover:text-[#00bcd4] transition-colors duration-300">문의</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero" class="relative bg-cover bg-center h-screen flex items-center justify-center text-center" style="background-image: url('resources/pictures/uploads/While_Streaming_Of_Pc_Is_Virtual_Shooter_Simulation_Woman_Vr_On_Online_First_Gamer_Girl_While_Multiplayer_Action_Playing_Uses_Person_Gaming_Static_Fighting_Shot.jpg');">
            <div class="absolute inset-0 bg-black opacity-70"></div>
            <div class="relative z-10 text-white p-6 max-w-4xl mx-auto">
                <h1 class="text-5xl md:text-7xl font-extrabold mb-4 leading-tight text-transparent bg-clip-text bg-gradient-to-r from-[#e94560] to-[#00bcd4]">
                    모바일 액션 게임의 미래를 창조합니다
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-200">
                    서울게임스튜디오는 iOS 및 Android 플랫폼을 위한 몰입감 넘치는 액션 게임 개발에 특화되어 있습니다. 혁신적인 게임 플레이와 놀라운 비주얼로 전 세계 플레이어를 사로잡습니다.
                </p>
                <a href="index.php#contact" class="bg-[#e94560] hover:bg-red-700 text-white font-bold py-4 px-8 rounded-full text-lg md:text-xl uppercase tracking-wider transition-all duration-300 transform hover:scale-105 shadow-lg">
                    프로젝트 시작하기
                </a>
            </div>
        </section>

        <div class="container mx-auto px-4 py-8">
            
<div class="regShieldWrap">
<div class="privacy-policy">
  <div class="introduction">
    <p>서울게임스튜디오 주식회사 에 오신 것을 환영합니다. 본 개인 정보 보호 정책은 귀하의 개인 데이터를 보호하고 관련 법률에 따른 귀하의 권리를 보장하기 위해 마련되었습니다. 본 문서는 2025년 07월 31일를 기준으로 작성되었으며, 필요에 따라 변경될 수 있습니다.</p>
  </div>

  <div class="personal-information-collection">
    <h2>개인 정보의 수집</h2>
    <p>서울게임스튜디오 주식회사 는 고객 서비스 개선 및 최적화를 위해 필요한 최소한의 개인 정보를 수집합니다. 수집되는 데이터의 종류는 일반적으로 다음과 같습니다:</p>
    <ul>
      <li>이름</li>
      <li>연락처 (이메일, 전화번호)</li>
      <li>배송 주소</li>
      <li>결제 정보</li>
    </ul>
  </div>

  <div class="use-of-information">
    <h2>개인 정보의 사용</h2>
    <p>수집된 개인 정보는 다음과 같은 목적으로 사용됩니다:</p>
    <ul>
      <li>주문 처리 및 배송</li>
      <li>고객 문의 및 지원</li>
      <li>서비스 개선 및 맞춤형 서비스 제공</li>
      <li>법적 의무 준수</li>
    </ul>
  </div>

  <div class="cookies-policy">
    <h2>쿠키 정책</h2>
    <p>서울게임스튜디오 주식회사 는 사이트 기능을 제공하고 사용자 경험을 개선하기 위해 쿠키를 사용합니다. 사용되는 쿠키는 기능적 쿠키, 분석 쿠키 및 광고 쿠키가 포함됩니다. 쿠키 사용에 대한 동의를 철회하거나 관리하려면 브라우저 설정을 조정할 수 있습니다. 더 많은 정보는 cookie-statement.php에서 확인할 수 있습니다.</p>
  </div>

  <div class="third-party-services">
    <h2>제삼자 서비스</h2>
    <p>우리는 서비스 제공을 위해 제삼자 서비스를 이용할 수 있으며, 해당 서비스 제공자도 고객의 개인 데이터를 수집할 수 있습니다. 모든 제삼자 서비스 제공자는 관련 법률을 준수하며, 필요한 경우 추가적인 보안 조치를 취합니다.</p>
  </div>

  <div class="data-protection">
    <h2>데이터 보안</h2>
    <p>귀하의 개인 데이터 보호는 매우 중요합니다. 서울게임스튜디오 주식회사 는 데이터 손실, 오용, 무단 접근 및 공개를 막기 위해 보안 조치를 취하고 있습니다. 하지만 인터넷 통한 데이터 전송은 완전히 안전하지 않으며, 따라서 귀하의 전송에 대한 보장을 제공할 수 없습니다.</p>
  </div>

  <div class="data-access-and-deletion">
    <h2>데이터 접근 및 삭제</h2>
    <p>귀하의 개인 정보에 대한 접근, 수정, 삭제를 요청할 권리가 있습니다. 이러한 요청은 info@seoulgamestudio.kr로 연락하거나 당사의 연락처 (+82 (2) 6000-1234)로 문의하여 제출할 수 있습니다. 요청 처리는 관련 법률에 따라 신속히 이뤄질 것입니다.</p>
  </div>

  <div class="policies-on-payments-returns">
    <h2>결제 및 반품 정책</h2>
    <h3>결제</h3>
    <p>우리는 다양한 결제 옵션을 제공하며, 모든 금융 정보는 SSL 암호화를 통해 보호됩니다. 승인된 결제 수단 외에는 다른 방식의 거래를 수락하지 않습니다.</p>
    <h3>반품 및 환불</h3>
    <p>제품에 만족하지 않으실 경우, 제품 수령 후 14일 이내에 반품 및 환불을 요청할 수 있습니다. 제품은 원상태를 유지해야 하며, 배송비는 고객 부담입니다.</p>
  </div>

  <div class="changes-to-policy">
    <h2>정책 변경</h2>
    <p>서울게임스튜디오 주식회사 는 본 정책의 변경 사항을 사전 통지 없이 수행할 권리를 보유합니다. 변경된 정책은 본 페이지에 게시되며, 공지 후 즉시 효력이 발생합니다.</p>
  </div>

  <div class="contact-information">
    <h2>연락처 정보</h2>
    <p>개인 정보 보호 정책에 대한 질문이나 문의사항이 있으시다면, 언제든지 우리의 고객 지원 팀에 연락해 주십시오:</p>
    <ul>
      <li>이메일: <span id="contact-email">info@seoulgamestudio.kr</span></li>
      <li>전화번호: <span id="contact-tel">+82 (2) 6000-1234</span></li>
      <li>주소: <span id="contact-address">서울특별시 강남구 테헤란로 427, 위워크타워 10층, 우편번호 06159, 대한민국</span></li>
    </ul>
  </div>
</div>
</div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2e2e4a] text-white py-12">
        <div class="container mx-auto px-4">
            <a href="./" class="inline-block mb-6">
                <img src="resources/pictures/logo.png" alt="서울게임스튜디오 로고" class="h-12 mx-auto">
            </a>
            <p class="text-gray-200 mb-6">&copy; 2025 서울게임스튜디오 주식회사. 모든 권리 보유.</p>
            <div class="flex flex-wrap justify-center space-x-4 text-sm text-gray-300">
                <a href="privacy-policy.php" class="hover:text-[#00bcd4] transition-colors duration-300">개인정보처리방침</a>
                <a href="terms-of-use.php" class="hover:text-[#00bcd4] transition-colors duration-300">이용약관</a>
                <a href="disclosures.php" class="hover:text-[#00bcd4] transition-colors duration-300">면책조항</a>
                <a href="cookie-statement.php" class="hover:text-[#00bcd4] transition-colors duration-300">쿠키 정책</a>
            </div>
        </div>
    </footer>

    </script>
<script src="resources/app.js"></script>
</body>
</html>