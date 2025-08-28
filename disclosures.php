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
<div class="disclaimer" id="disclaimer-section">
    <p>안녕하세요, 서울게임스튜디오 주식회사 에 방문해주셔서 감사합니다. 본 웹사이트의 이용약관 및 개인정보 처리방침을 소개드리오니, 주의 깊게 읽어주시기 바랍니다. 2025년 08월 03일일자 이후로 적용됩니다.</p>

    <div class="terms-section-box" id="terms-and-conditions">
        <h2>이용약관</h2>
        <p>서울게임스튜디오 주식회사 을 사용함으로써 귀하는 다음의 이용약관에 동의하는 것으로 간주됩니다. 본 약관은 사용자에 대한 법적 권리와 의무를 규정합니다.</p>
        <ul>
            <li class="terms-list-item">웹사이트에 포함된 모든 콘텐츠는 서울게임스튜디오 주식회사 의 소유이며, 서면 승인 없이 복제, 배포, 수정할 수 없습니다.</li>
            <li class="terms-list-item">사용자는 개인적이고 비상업적인 목적으로만 본 웹사이트를 이용할 수 있습니다.</li>
            <li class="terms-list-item">부적절한 사용 또는 불법적인 접근을 시도할 경우, 법적 조치를 받을 수 있습니다.</li>
        </ul>
    </div>

    <div class="privacy-policy" id="privacy-policy-section">
        <h2>개인정보 처리방침</h2>
        <p>서울게임스튜디오 주식회사 는 사용자의 개인정보 보호를 중요시하며, 대한민국의 관련 법률에 따라 책임을 다하고 있습니다. 이를 위해 저희는 사용자 개인정보의 수집, 이용, 제공 및 관리에 관한 방침을 다음과 같이 구현하고 있습니다.</p>
        <ul>
            <li class="privacy-item">개인정보 수집 항목: 이름, 이메일 주소, 배송 주소 등 기본적인 정보를 요청합니다.</li>
            <li class="privacy-item">이용 목적: 고객 서비스 제공, 주문 처리 및 배송, 서비스 개선 등을 위해 사용됩니다.</li>
            <li class="privacy-item">정보 보관: 법률이 정한 보유 및 이용 기간 동안 개인정보를 안전하게 보관합니다.</li>
            <li class="privacy-item">이용자의 권리: 사용자는 언제든지 개인정보 삭제, 열람, 정정 등의 요청을 할 권리가 있습니다.</li>
        </ul>
    </div>

    <div class="cookies-section-wrap" id="cookies-policy-section">
        <h2>쿠키 정책</h2>
        <p>웹사이트의 효율적인 운영을 위해 쿠키가 사용됩니다. 쿠키는 사용자의 컴퓨터에 저장되는 작은 데이터 파일로서, 웹사이트 사용 경험을 향상시키기 위해 사용됩니다. 이에 대한 상세 정보는 쿠키 설정에서 확인할 수 있습니다.</p>
        <ul>
            <li class="cookies-item">쿠키 유형: 성능 쿠키, 기능 쿠키, 타겟팅 쿠키 등을 사용할 수 있습니다.</li>
            <li class="cookies-item">쿠키 관리: 사용자는 브라우저 설정을 통해 쿠키 사용을 거부하거나 삭제할 수 있습니다.</li>
        </ul>
    </div>

    <div class="data-protection" id="data-protection-section">
        <h2>데이터 보호</h2>
        <p>서울게임스튜디오 주식회사 는 사용자 개인정보를 보호하기 위해 적절한 기술적, 관리적 보호 조치를 취합니다. 사용자 데이터의 보호를 위한 대응 체계와 절차를 구축하여, 불법적인 접근 및 정보 누출을 방지합니다.</p>
    </div>

    <div class="liability" id="liability-section">
        <h2>책임 제한</h2>
        <p>서울게임스튜디오 주식회사 는 웹사이트의 정보와 관련된 최신성과 정확성을 유지하기 위해 최선을 다합니다. 그러나 웹사이트의 사용으로 인해 발생할 수 있는 직접적 또는 간접적인 손해에 대해 책임을 지지 않습니다.</p>
        <ul>
            <li class="liability-item">정보의 오류 또는 누락에 대한 책임은 사용자가 스스로 확인해야 합니다.</li>
            <li class="liability-item">외부 링크 클릭 시 발생할 수 있는 문제는 웹사이트의 관리 범위를 벗어납니다.</li>
        </ul>
    </div>

    <div class="changes" id="changes-policy-section">
        <h2>정책 변경</h2>
        <p>본 약관과 정책들은 서울게임스튜디오 주식회사 의 재량에 따라 변경될 수 있으며, 모든 변경사항은 웹사이트에 게시됩니다. 사용자는 변경사항을 주기적으로 확인할 책임이 있습니다.</p>
    </div>

    <p>이용에 대한 불확실한 부분이나 질문이 있을 경우 언제든지 문의해주시기 바랍니다. 감사합니다.</p>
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