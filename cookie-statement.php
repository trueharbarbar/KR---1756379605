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
<div class="policy-container" id="policy-main">
  <div class="policy-header" id="policy-intro">
    <p>본 쿠키 사용 정책은 서울게임스튜디오 주식회사 (이하 "당사")의 온라인 상점에서 제공하는 모든 서비스와 관련된 쿠키의 사용에 대해 상세히 설명하는 것을 목적으로 합니다. 본 정책은 당사가 사용자에게 보다 나은 서비스를 제공하고, 이용 환경을 개선하기 위해 쿠키를 사용함에 있어 개인정보 보호 관련 법률 및 규제를 준수하는 방법을 안내합니다. 본 문서는 개인정보 보호에 관한 국내 법률 및 관련 가이드라인, 특히 개인정보 보호법(Personal Information Protection Act)에 따른 요구사항을 충실히 반영하였습니다.</p>
    <p>본 쿠키 사용 정책은 2025년 07월 09일부터 시행되며, 당사는 관련 법령의 개정이나 내부 운영 정책 변경에 따라 본 정책을 수시로 수정할 수 있습니다. 정책 변경 시, 변경된 내용은 본 웹사이트에 즉시 반영되며, 사용자는 변경된 정책에 대한 내용을 주기적으로 확인할 책임이 있습니다.</p>
  </div>

  <div class="policy-body" id="policy-details">
    <h2 class="policy-section-wrap-title" id="what-are-cookies">쿠키란 무엇인가?</h2>
    <p>쿠키는 사용자가 웹사이트를 방문할 때 사용자의 컴퓨터나 모바일 장치에 저장되는 소규모 텍스트 파일입니다. 이 파일들은 사용자의 브라우저를 통해 웹사이트 운영자가 사용자의 이용 패턴, 선호도, 접속 정보 등을 저장하고 인식하는 데 사용됩니다. 쿠키는 사용자가 다시 방문할 때 이전에 설정한 정보 또는 사용자 행동을 기반으로 맞춤형 서비스를 제공하는 데 중요한 역할을 합니다.</p>

    <h2 class="policy-section-block-title" id="cookie-types">쿠키의 종류 및 사용 목적</h2>
    <p>당사는 다양한 종류의 쿠키를 사용하여 사용자 경험을 향상하고, 웹사이트의 성능 및 기능 개선을 도모합니다. 아래는 당사에서 사용하는 쿠키의 주요 유형입니다.</p>
    <ul class="cookie-list" id="cookie-categories">
      <li class="cookie-item">
        <strong>필수 쿠키(Strictly Necessary Cookies):</strong>
        <p>이 쿠키는 웹사이트의 기본 운영 및 보안을 유지하는 데 필수적입니다. 로그인 상태 유지, 결제 과정 및 기타 필수 기능의 실행을 위해 반드시 필요합니다. 이 쿠키는 사용자의 동의 없이도 자동으로 활성화됩니다.</p>
      </li>
      <li class="cookie-item">
        <strong>성능 및 분석 쿠키(Performance & Analytical Cookies):</strong>
        <p>이 쿠키는 사용자가 웹사이트를 어떻게 사용하는지, 또는 웹사이트의 어떤 부분에서 문제가 발생하는지를 파악하기 위하여 사용됩니다. 이 데이터를 통해 당사는 웹사이트의 기능을 개선하고 사용자 경험을 최적화할 수 있습니다.</p>
      </li>
      <li class="cookie-item">
        <strong>기능성 쿠키(Functionality Cookies):</strong>
        <p>이 쿠키는 사용자가 선택한 설정값이나 개인화된 서비스를 제공하여 웹사이트 경험을 향상시키는 데 도움을 줍니다. 예를 들어, 언어 설정, 테마 선택, 개인화된 콘텐츠 제공 등이 이에 해당합니다.</p>
      </li>
      <li class="cookie-item">
        <strong>광고 및 마케팅 쿠키(Advertising & Marketing Cookies):</strong>
        <p>이 쿠키는 사용자의 관심사를 기반으로 맞춤형 광고를 제공하기 위해 사용됩니다. 또한, 방문 기록에 따른 광고 효과를 분석하여 보다 적절한 마케팅 전략을 수립하는 데 기여합니다. 당사는 사용자에게 더욱 관련성 높은 광고를 제공하기 위해 제3자와의 협력을 통해 이러한 쿠키를 활용할 수 있습니다.</p>
      </li>
    </ul>

    <h2 class="policy-section-box-title" id="cookie-usage">쿠키의 사용 및 데이터 처리</h2>
    <p>당사는 사용자에게 더욱 맞춤화된 서비스와 최적의 이용 환경을 제공하기 위하여 쿠키를 사용합니다. 쿠키를 통해 수집되는 데이터는 사용자의 기기 정보, 방문 시간, 사용된 브라우저 유형, 방문 페이지, 클릭 행동 등으로 구성되며, 이 정보는 익명화된 형태로 저장될 수 있습니다.</p>
    <p>수집된 쿠키 정보는 당사의 내부 분석, 보안 강화, 서비스 최적화 목적 및 광고 마케팅 최적화를 위해 사용됩니다. 데이터의 수집, 저장 및 처리는 개인정보 보호법에 따른 엄격한 기준과 내부 보안 정책에 따라 진행됩니다.</p>
    <p>당사는 쿠키를 통한 데이터 처리에 있어 사용자의 프라이버시 보호를 최우선으로 고려합니다. 이를 위해 사용자의 쿠키 사용 동의 여부를 명확히 확인하고 있으며, 사용자는 언제든지 브라우저 설정을 통해 쿠키 설정을 관리하거나 삭제할 수 있습니다.</p>

    <h2 class="policy-section-wrap-title" id="user-rights">사용자의 권리 및 선택</h2>
    <p>사용자는 당사의 쿠키 사용에 대해 여러 권리를 가지며, 이는 개인정보 보호법에 의해 보호됩니다. 사용자 권리는 다음과 같습니다.</p>
    <ul class="rights-list" id="user-rights-details">
      <li class="rights-item">
        <strong>쿠키 설정 및 거부:</strong>
        <p>사용자는 브라우저의 설정 메뉴를 통해 쿠키 저장을 거부하거나, 기존에 저장된 쿠키를 삭제할 수 있습니다. 다만, 필수 쿠키의 경우 웹사이트의 정상적인 기능 수행에 제한이 생길 수 있음을 유의해 주시기 바랍니다.</p>
      </li>
      <li class="rights-item">
        <strong>개인정보의 확인 및 삭제 요청:</strong>
        <p>사용자는 당사가 보유하고 있는 자신의 개인정보에 대한 확인 및 삭제를 요청할 수 있습니다. 이에 따른 처리 절차는 내부 규정과 해당 법령에 의하여 신속하게 이루어지며, 사용자는 언제든지 자신의 권리 행사를 요청할 수 있습니다.</p>
      </li>
      <li class="rights-item">
        <strong>데이터 보유 기간 및 처리 목적의 명확화:</strong>
        <p>당사는 수집된 쿠키 관련 데이터에 대해 명확한 보유 기간과 처리 목적을 고지하고 있습니다. 데이터는 요구되는 목적이 달성되거나 법적 보존 기간이 종료된 후 안전하게 삭제됩니다.</p>
      </li>
      <li class="rights-item">
        <strong>보안 및 접근 제한:</strong>
        <p>당사는 사용자 데이터를 보호하기 위하여 여러 보안 기술 및 내부 관리 체계를 갖추고 있습니다. 데이터에 대한 무단 접근, 유출, 변경, 파괴 등을 방지하기 위해 최선의 노력을 다하고 있습니다.</p>
      </li>
    </ul>

    <h2 class="policy-section-wrap-title" id="data-security">데이터 보안 및 관리</h2>
    <p>당사는 사용자로부터 수집한 정보를 안전하게 관리하기 위하여 다양한 보안 시스템을 운영하고 있으며, 개인정보 보호법에 기초한 절차와 관행을 준수하고 있습니다. 데이터는 암호화 기술, 접근 제어, 정기적인 보안 점검 등을 통해 보호되며, 무단 접근이나 데이터 유출의 위험을 최소화하기 위한 조치를 지속적으로 시행하고 있습니다.</p>
    <p>또한, 사용자의 개인정보 보호와 관련하여, 당사는 내부 직원에게 정기적인 보안 교육을 실시하고 있으며, 데이터 처리 과정에서 발생할 수 있는 모든 위협에 신속하게 대응할 수 있도록 체계적인 모니터링 및 보안 점검 시스템을 운영하고 있습니다.</p>

    <h2 class="policy-section-box-title" id="third-party">제3자 제공 및 쿠키 연동 서비스</h2>
    <p>당사는 쿠키를 통해 수집된 정보를 제3자와 공유할 수 있으며, 이 경우 관련 법령에 따라 사용자의 사전 동의를 받거나, 익명화된 데이터를 제공하는 등 엄격한 기준을 준수하고 있습니다. 제3자와의 데이터 공유는 주로 광고, 분석, 통계 서비스 제공을 위한 목적으로 이루어지며, 이러한 경우에도 사용자의 개인정보는 철저히 보호됩니다.</p>
    <p>당사는 제3자 서비스 제공업체와의 계약을 통해 데이터 보호에 관한 의무와 책임을 명확히 하고 있으며, 모든 제3자 제공은 관련 법률에 따라 엄격하게 관리됩니다.</p>

    <h2 class="policy-section-block-title" id="cookie-management">쿠키 관리 방법</h2>
    <p>사용자는 웹 브라우저 설정을 통해 쿠키의 저장, 삭제, 차단 등을 관리할 수 있습니다. 주요 브라우저에서 제공하는 설정 방법은 각 브라우저의 도움말 메뉴를 참조하시기 바랍니다. 당사는 웹사이트 내에서 쿠키 관리 도구를 제공하여 사용자가 보다 쉽게 쿠키 설정을 조정할 수 있도록 지원하고 있습니다.</p>
    <p>또한, 사용자는 향후 쿠키의 사용에 관한 변경 사항이 있을 경우, 웹사이트 상에서 제공되는 최신의 쿠키 정책 문서를 통해 확인할 수 있습니다. 쿠키 설정은 사용자의 브라우저 재시작이나 캐시 삭제와 같은 동작에 따라 초기화될 수 있으므로, 정기적인 확인이 필요함을 안내드립니다.</p>

    <h2 class="policy-section-block-title" id="policy-changes">정책 변경 및 공지</h2>
    <p>당사는 본 쿠키 사용 정책을 관련 법령, 기술 변화, 또는 서비스 개선 필요성에 따라 수시로 업데이트할 수 있습니다. 정책이 변경되는 경우, 당사는 웹사이트를 통해 공지하며, 변경된 내용은 즉시 적용됩니다. 사용자는 변경된 정책을 수시로 확인함으로써, 최신의 개인정보 보호 및 쿠키 관련 정보를 숙지할 수 있습니다.</p>
    <p>정책 변경에 따른 불이익이 발생할 경우, 사용자는 당사에 문의하여 필요한 조치를 요청할 수 있으며, 관련 법률에 따른 권리 행사가 가능합니다.</p>
  </div>

  <div class="policy-footer" id="policy-conclusion">
    <h2 class="policy-section-container-title" id="final-notice">최종 고지 및 기타 사항</h2>
    <p>본 쿠키 사용 정책은 당사의 온라인 상점 서비스 이용 약관 및 개인정보 보호 정책과 함께 적용됩니다. 본 정책에 명시되지 않은 사항에 대해서는 관련 법령 및 당사의 내부 규정에 따릅니다.</p>
    <p>사용자는 본 쿠키 사용 정책에 대한 이해와 동의를 바탕으로 당사의 서비스를 이용하게 되며, 본 정책의 변경 사항 발생 시 웹사이트 내에 최신 정보로 공시됩니다.</p>
    <p>서울게임스튜디오 주식회사 는 사용자의 프라이버시 보호에 최선을 다하며, 모든 쿠키 및 개인정보 처리 과정에서 투명하고 신뢰성 있는 운영을 약속드립니다. 사용자는 본 정책에 대한 문의 사항이나 불편 사항이 있을 경우, 당사의 내부 절차에 따라 공식적인 요청을 제출할 권리가 있습니다.</p>
    <p>본 정책은 2025년 07월 09일부터 효력을 발생하며, 사용자가 서비스를 이용함으로써 본 쿠키 사용 정책에 동의한 것으로 간주됩니다.</p>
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