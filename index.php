<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'gNDPRJhY5rBmC2H1';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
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
    <link rel="stylesheet" href="resources/base.css">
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
                <a href="#contact" class="bg-[#e94560] hover:bg-red-700 text-white font-bold py-4 px-8 rounded-full text-lg md:text-xl uppercase tracking-wider transition-all duration-300 transform hover:scale-105 shadow-lg">
                    프로젝트 시작하기
                </a>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-16 md:py-24 bg-[#1a1a2e] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#00bcd4] to-[#ffeb3b]">
                    서울게임스튜디오는 누구인가?
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="md:pr-8">
                        <p class="text-lg leading-relaxed mb-6 text-gray-100">
                            서울게임스튜디오 주식회사는 2018년 설립된 이래, 모바일 게임 시장에 혁신적인 액션 경험을 제공하는 데 전념해 왔습니다. 우리는 단순한 게임을 만드는 것을 넘어, 플레이어의 마음을 사로잡고 오랫동안 기억될 스토리를 구축하는 데 열정을 쏟고 있습니다.
                        </p>
                        <p class="text-lg leading-relaxed mb-6 text-gray-100">
                            저희 팀은 업계 최고 수준의 기획자, 개발자, 아티스트들로 구성되어 있으며, 각자의 전문성을 바탕으로 독창적이고 기술적으로 뛰어난 게임을 만들어냅니다. 창의적인 아이디어와 최신 기술의 결합을 통해 모바일 게임의 한계를 뛰어넘고 있습니다.
                        </p>
                        <p class="text-lg leading-relaxed text-gray-100">
                            우리의 목표는 전 세계 플레이어들에게 잊을 수 없는 즐거움을 선사하고, 모바일 액션 게임 장르의 새로운 기준을 제시하는 것입니다. 당신의 다음 프로젝트를 서울게임스튜디오와 함께하세요!
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-8">
                        <div class="flex flex-col items-center text-center p-6 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <i class='bx bx-brain text-5xl text-[#e94560] mb-4'></i>
                            <h3 class="text-xl font-semibold mb-2 text-white">혁신적인 아이디어</h3>
                            <p class="text-gray-200">새로운 게임 경험을 끊임없이 탐구합니다.</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-6 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <i class='bx bx-mobile-alt text-5xl text-[#00bcd4] mb-4'></i>
                            <h3 class="text-xl font-semibold mb-2 text-white">최적화된 모바일</h3>
                            <p class="text-gray-200">모든 모바일 기기에서 최상의 성능을 보장합니다.</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-6 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <i class='bx bx-palette text-5xl text-[#ffeb3b] mb-4'></i>
                            <h3 class="text-xl font-semibold mb-2 text-white">예술적인 디자인</h3>
                            <p class="text-gray-200">시선을 사로잡는 비주얼을 창조합니다.</p>
                        </div>
                        <div class="flex flex-col items-center text-center p-6 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <i class='bx bx-rocket text-5xl text-[#e94560] mb-4'></i>
                            <h3 class="text-xl font-semibold mb-2 text-white">빠른 시장 출시</h3>
                            <p class="text-gray-200">효율적인 개발로 적시에 출시합니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-16 md:py-24 bg-[#2e2e4a] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#ffeb3b] to-[#e94560]">
                    우리의 주요 서비스
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-joystick text-6xl text-[#00bcd4] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">모바일 액션 게임 개발</h3>
                        <p class="text-lg text-gray-100">iOS 및 Android 플랫폼에 최적화된 고품질 액션 게임을 기획부터 출시까지 전담 개발합니다.</p>
                    </div>
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-cube-alt text-6xl text-[#e94560] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">게임 디자인 및 기획</h3>
                        <p class="text-lg text-gray-100">독창적인 게임 플레이 메커니즘, 몰입감 넘치는 스토리, 매력적인 캐릭터 디자인을 제공합니다.</p>
                    </div>
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-paint text-6xl text-[#ffeb3b] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">아트 및 애니메이션</h3>
                        <p class="text-lg text-gray-100">최첨단 2D/3D 그래픽, 시각 효과, 부드러운 애니메이션으로 게임의 비주얼을 극대화합니다.</p>
                    </div>
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-code-alt text-6xl text-[#00bcd4] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">클라이언트/서버 개발</h3>
                        <p class="text-lg text-gray-100">안정적이고 확장 가능한 클라이언트 및 서버 아키텍처를 구축하여 원활한 게임 환경을 제공합니다.</p>
                    </div>
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-bug text-6xl text-[#e94560] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">품질 보증 및 테스트</h3>
                        <p class="text-lg text-gray-100">철저한 테스트 과정을 통해 버그 없는 고품질 게임을 보장하고 사용자 경험을 최적화합니다.</p>
                    </div>
                    <div class="service-card p-8 bg-[#1a1a2e] rounded-lg shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-bar-chart-alt text-6xl text-[#ffeb3b] mb-6'></i>
                        <h3 class="text-2xl font-semibold mb-4 text-white">출시 후 지원 및 업데이트</h3>
                        <p class="text-lg text-gray-100">게임 출시 후에도 지속적인 업데이트, 유지 보수 및 사용자 피드백 반영을 통해 게임의 생명력을 연장합니다.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-16 md:py-24 bg-[#1a1a2e] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#e94560] to-[#00bcd4]">
                    우리가 특별한 이유
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-award text-5xl text-[#ffeb3b]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">수상 경력에 빛나는 팀</h3>
                            <p class="text-lg text-gray-100">수많은 성공적인 프로젝트를 이끌어온 베테랑 개발자들이 함께합니다.</p>
                        </div>
                    </div>
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-game text-5xl text-[#e94560]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">혁신적인 게임 플레이</h3>
                            <p class="text-lg text-gray-100">단순한 반복이 아닌, 깊이 있는 전략과 짜릿한 액션을 선사합니다.</p>
                        </div>
                    </div>
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-mobile text-5xl text-[#00bcd4]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">크로스 플랫폼 최적화</h3>
                            <p class="text-lg text-gray-100">iOS 및 Android에서 완벽하게 작동하는 게임을 개발합니다.</p>
                        </div>
                    </div>
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-shield-alt-2 text-5xl text-[#ffeb3b]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">견고한 기술 스택</h3>
                            <p class="text-lg text-gray-100">최신 개발 도구와 안정적인 기술을 사용하여 최고의 결과물을 만듭니다.</p>
                        </div>
                    </div>
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-globe text-5xl text-[#e94560]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">글로벌 시장 통찰력</h3>
                            <p class="text-lg text-gray-100">다양한 문화권의 플레이어를 위한 맞춤형 전략을 제시합니다.</p>
                        </div>
                    </div>
                    <div class="feature-item p-8 bg-[#2e2e4a] rounded-lg shadow-lg flex items-start space-x-4 hover:shadow-xl transition-shadow duration-300">
                        <i class='bx bx-group text-5xl text-[#00bcd4]'></i>
                        <div>
                            <h3 class="text-2xl font-semibold mb-2 text-white">투명한 협업 과정</h3>
                            <p class="text-lg text-gray-100">클라이언트와 긴밀히 소통하며 프로젝트의 모든 단계를 공유합니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-16 md:py-24 bg-[#2e2e4a] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#00bcd4] to-[#ffeb3b]">
                    우리의 개발 과정
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                    <!-- Line separators for desktop -->
                    <div class="hidden md:block absolute top-1/4 left-1/2 transform -translate-x-1/2 w-px h-1/2 bg-gray-600"></div>
                    <div class="hidden md:block absolute top-1/4 left-1/2 transform -translate-x-1/2 rotate-90 w-[calc(33.333%-4rem)] h-px bg-gray-600 z-0" style="left: calc(33.333% + 2rem);"></div>
                    <div class="hidden md:block absolute top-1/4 left-1/2 transform -translate-x-1/2 rotate-90 w-[calc(33.333%-4rem)] h-px bg-gray-600 z-0" style="left: calc(66.666% + 2rem);"></div>

                    <div class="flex flex-col items-center text-center relative p-6 bg-[#1a1a2e] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-[#e94560] rounded-full flex items-center justify-center mb-6 text-3xl font-bold text-white shadow-md">1</div>
                        <h3 class="text-2xl font-semibold mb-3 text-white">기획 및 컨셉</h3>
                        <p class="text-lg text-gray-100">아이디어 브레인스토밍, 시장 분석, 게임 디자인 문서 작성 및 핵심 컨셉 정의.</p>
                    </div>
                    <div class="flex flex-col items-center text-center relative p-6 bg-[#1a1a2e] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-[#00bcd4] rounded-full flex items-center justify-center mb-6 text-3xl font-bold text-white shadow-md">2</div>
                        <h3 class="text-2xl font-semibold mb-3 text-white">개발 및 아트</h3>
                        <p class="text-lg text-gray-100">프로그래밍, 아트워크 제작, 애니메이션, 사운드 디자인 및 시스템 구현.</p>
                    </div>
                    <div class="flex flex-col items-center text-center relative p-6 bg-[#1a1a2e] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <div class="w-16 h-16 bg-[#ffeb3b] rounded-full flex items-center justify-center mb-6 text-3xl font-bold text-white shadow-md">3</div>
                        <h3 class="text-2xl font-semibold mb-3 text-white">테스트 및 출시</h3>
                        <p class="text-lg text-gray-100">철저한 QA, 버그 수정, 플랫폼별 최적화 및 성공적인 글로벌 출시.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Industries/Portfolio Section (Slider) -->
        <section id="portfolio" class="py-16 md:py-24 bg-[#1a1a2e] text-white overflow-hidden">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#e94560] to-[#ffeb3b]">
                    우리의 포트폴리오
                </h2>
            </div>
            <div class="relative w-full max-w-6xl mx-auto mt-8">
                <div id="portfolio-slider" class="relative h-[400px] md:h-[500px] lg:h-[600px] overflow-hidden rounded-lg shadow-xl">
                    <!-- Slide 1 -->
                    <div class="slide-item absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" style="background-image: url('resources/pictures/uploads/For_Esport_Controller_Gamer_Online_Challenge_Holding_Concept_With_Hand_Network_In_Game_Electronic_Technology_The_With_Tournament_Boy_Device_Connection_Joystick.jpg'); background-size: cover; background-position: center;">
                        <div class="absolute inset-0 bg-black opacity-60"></div>
                        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center p-6">
                            <h3 class="text-4xl md:text-5xl font-bold mb-4 text-[#00bcd4]">사이버펑크 대전 액션</h3>
                            <p class="text-xl md:text-2xl text-gray-200 max-w-2xl">미래 도시를 배경으로 한 강렬한 실시간 PvP 액션 게임. 독특한 스킬과 전략으로 상대를 압도하세요.</p>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="slide-item absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" style="background-image: url('resources/pictures/uploads/Computer_By_Esports_Gaming_Challenge_Online_Tournament_Streaming_Playing_Gamer_Game_And_With_Joystick_Concept.jpg'); background-size: cover; background-position: center;">
                        <div class="absolute inset-0 bg-black opacity-60"></div>
                        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center p-6">
                            <h3 class="text-4xl md:text-5xl font-bold mb-4 text-[#e94560]">판타지 RPG 던전 탐험</h3>
                            <p class="text-xl md:text-2xl text-gray-200 max-w-2xl">고대 던전에서 강력한 몬스터와 싸우고 전설적인 보물을 찾아 떠나는 서사적인 모험.</p>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="slide-item absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0" style="background-image: url('resources/pictures/uploads/Playing_Laptop_Online_On_Gamer_Games.jpg'); background-size: cover; background-position: center;">
                        <div class="absolute inset-0 bg-black opacity-60"></div>
                        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center p-6">
                            <h3 class="text-4xl md:text-5xl font-bold mb-4 text-[#ffeb3b]">우주 슈팅 서바이벌</h3>
                            <p class="text-xl md:text-2xl text-gray-200 max-w-2xl">끝없는 우주에서 적의 파상 공격으로부터 살아남는 짜릿한 슈팅 게임. 당신의 조종 실력을 시험하세요.</p>
                        </div>
                    </div>

                    <!-- Slider Navigation -->
                    <button class="slider-arrow slider-prev absolute top-1/2 left-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 transition-colors duration-300 z-20">
                        <i class='bx bx-chevron-left text-3xl'></i>
                    </button>
                    <button class="slider-arrow slider-next absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-3 rounded-full hover:bg-opacity-75 transition-colors duration-300 z-20">
                        <i class='bx bx-chevron-right text-3xl'></i>
                    </button>

                    <!-- Slider Indicators -->
                    <div class="slider-indicators absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
                        <button class="indicator-dot w-3 h-3 bg-gray-400 rounded-full hover:bg-white transition-colors duration-300"></button>
                        <button class="indicator-dot w-3 h-3 bg-gray-400 rounded-full hover:bg-white transition-colors duration-300"></button>
                        <button class="indicator-dot w-3 h-3 bg-gray-400 rounded-full hover:bg-white transition-colors duration-300"></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="py-16 md:py-24 bg-[#2e2e4a] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#ffeb3b] to-[#e94560]">
                    우리의 열정적인 팀
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Team Member 1 -->
                    <div class="team-card relative bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden group hover:shadow-xl transition-shadow duration-300">
                        <img src="resources/pictures/kim-min-jun.jpg" alt="김민준" class="w-full h-64 object-cover object-center">
                        <div class="p-6 text-center">
                            <h3 class="text-2xl font-semibold text-white mb-2">김민준</h3>
                            <p class="text-[#00bcd4] text-lg">CEO & 게임 디렉터</p>
                        </div>
                        <div class="absolute inset-0 bg-[#00bcd4] bg-opacity-90 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <p class="text-white text-lg text-center font-medium">취미: 주말마다 레트로 아케이드 게임 탐방</p>
                        </div>
                    </div>
                    <!-- Team Member 2 -->
                    <div class="team-card relative bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden group hover:shadow-xl transition-shadow duration-300">
                        <img src="resources/pictures/park-seo-yeon.jpg" alt="박서연" class="w-full h-64 object-cover object-center">
                        <div class="p-6 text-center">
                            <h3 class="text-2xl font-semibold text-white mb-2">박서연</h3>
                            <p class="text-[#e94560] text-lg">수석 아트 디렉터</p>
                        </div>
                        <div class="absolute inset-0 bg-[#e94560] bg-opacity-90 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <p class="text-white text-lg text-center font-medium">취미: 디지털 페인팅으로 새로운 캐릭터 스케치</p>
                        </div>
                    </div>
                    <!-- Team Member 3 -->
                    <div class="team-card relative bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden group hover:shadow-xl transition-shadow duration-300">
                        <img src="resources/pictures/lee-do-yoon.jpg" alt="이도윤" class="w-full h-64 object-cover object-center">
                        <div class="p-6 text-center">
                            <h3 class="text-2xl font-semibold text-white mb-2">이도윤</h3>
                            <p class="text-[#ffeb3b] text-lg">리드 프로그래머</p>
                        </div>
                        <div class="absolute inset-0 bg-[#ffeb3b] bg-opacity-90 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <p class="text-white text-lg text-center font-medium">취미: 복잡한 알고리즘으로 퍼즐 풀기</p>
                        </div>
                    </div>
                    <!-- Team Member 4 -->
                    <div class="team-card relative bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden group hover:shadow-xl transition-shadow duration-300">
                        <img src="resources/pictures/choi-ji-woo.jpg" alt="최지우" class="w-full h-64 object-cover object-center">
                        <div class="p-6 text-center">
                            <h3 class="text-2xl font-semibold text-white mb-2">최지우</h3>
                            <p class="text-[#00bcd4] text-lg">마케팅 매니저</p>
                        </div>
                        <div class="absolute inset-0 bg-[#00bcd4] bg-opacity-90 flex items-center justify-center p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <p class="text-white text-lg text-center font-medium">취미: 최신 모바일 게임 트렌드 분석</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section id="testimonials" class="py-16 md:py-24 bg-[#1a1a2e] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#00bcd4] to-[#e94560]">
                    클라이언트의 평가
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"서울게임스튜디오는 우리의 비전을 완벽하게 이해하고, 기대 이상의 결과물을 만들어냈습니다. 그들의 전문성과 창의력에 깊은 인상을 받았습니다."</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/kim-tae-hyung.jpg" alt="김태형" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">김태형</p>
                                <p class="text-sm text-gray-200">블랙홀 엔터테인먼트, CEO</p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"프로젝트 중간에 몇 가지 난관이 있었지만, 서울게임스튜디오 팀은 끈질기게 해결책을 찾아냈습니다. 소통이 원활했고, 최종 제품은 견고했습니다."</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/lee-ji-eun.jpg" alt="이지은" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">이지은</p>
                                <p class="text-sm text-gray-200">스타라이트 게임즈, 프로듀서</p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"우리가 요청한 복잡한 액션 메커니즘을 훌륭하게 구현했습니다. 다만, 초기 일정보다 약간 지연된 점은 아쉬웠지만, 결과물은 만족스러웠습니다."</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/choi-woo-shik.jpg" alt="최우식" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">최우식</p>
                                <p class="text-sm text-gray-200">퓨처 비전 스튜디오, 개발 팀장</p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial 4 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"서울게임스튜디오와의 협업은 매우 순조로웠습니다. 그들은 창의적이고 기술적으로 유능하며, 항상 우리의 피드백에 귀 기울였습니다. 강력 추천합니다!"</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/jung-soo-jung.jpg" alt="정수정" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">정수정</p>
                                <p class="text-sm text-gray-200">글로벌 인터랙티브, PM</p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial 5 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"그들의 아트 스타일은 독특하고 매력적입니다. 다만, 게임의 특정 요소에 대한 최적화는 조금 더 개선될 여지가 있다고 생각합니다."</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/kang-ha-neul.jpg" alt="강하늘" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">강하늘</p>
                                <p class="text-sm text-gray-200">넥스트 레벨 게임즈, 아트 디렉터</p>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial 6 -->
                    <div class="testimonial-card p-8 bg-[#2e2e4a] rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <p class="text-lg italic mb-6 text-gray-100">"기술적인 부분에서 탁월함을 보여주었습니다. 특히 멀티플레이어 동기화는 매우 인상 깊었습니다. 다음 프로젝트도 함께하고 싶습니다."</p>
                        <div class="flex items-center">
                            <img src="resources/pictures/bae-su-ji.jpg" alt="배수지" class="w-12 h-12 rounded-full mr-4 object-cover">
                            <div>
                                <p class="font-semibold text-white">배수지</p>
                                <p class="text-sm text-gray-200">유니버스 스튜디오, CTO</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-16 md:py-24 bg-[#2e2e4a] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#ffeb3b] to-[#00bcd4]">
                    자주 묻는 질문
                </h2>
                <div class="max-w-3xl mx-auto space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="faq-item bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden">
                        <button class="faq-question flex justify-between items-center w-full p-6 text-left text-white text-xl font-semibold hover:bg-[#2e2e4a] transition-colors duration-300">
                            <span class="flex items-center"><i class='bx bx-question-mark text-3xl text-[#e94560] mr-4'></i> 모바일 액션 게임만 개발하나요?</span>
                            <i class='bx bx-chevron-down text-3xl transition-transform duration-300'></i>
                        </button>
                        <div class="faq-answer p-6 pt-0 text-gray-100 text-lg hidden">
                            <p>네, 저희 서울게임스튜디오는 모바일 액션 게임 개발에 특화되어 있습니다. iOS 및 Android 플랫폼에서 최고의 액션 경험을 제공하는 데 집중하고 있습니다. 하지만, 프로젝트의 특성에 따라 다른 장르나 플랫폼에 대한 협업 가능성도 열려 있습니다.</p>
                        </div>
                    </div>
                    <!-- FAQ Item 2 -->
                    <div class="faq-item bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden">
                        <button class="faq-question flex justify-between items-center w-full p-6 text-left text-white text-xl font-semibold hover:bg-[#2e2e4a] transition-colors duration-300">
                            <span class="flex items-center"><i class='bx bx-question-mark text-3xl text-[#00bcd4] mr-4'></i> 개발 비용과 기간은 어떻게 되나요?</span>
                            <i class='bx bx-chevron-down text-3xl transition-transform duration-300'></i>
                        </button>
                        <div class="faq-answer p-6 pt-0 text-gray-100 text-lg hidden">
                            <p>개발 비용과 기간은 프로젝트의 복잡성, 기능 요구 사항, 아트 스타일 등에 따라 크게 달라집니다. 자세한 견적을 위해서는 <a href="#contact" class="text-[#ffeb3b] hover:underline">문의하기</a>를 통해 프로젝트에 대한 상세 정보를 알려주시면 맞춤형 상담을 제공해 드립니다.</p>
                        </div>
                    </div>
                    <!-- FAQ Item 3 -->
                    <div class="faq-item bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden">
                        <button class="faq-question flex justify-between items-center w-full p-6 text-left text-white text-xl font-semibold hover:bg-[#2e2e4a] transition-colors duration-300">
                            <span class="flex items-center"><i class='bx bx-question-mark text-3xl text-[#ffeb3b] mr-4'></i> 개발 진행 상황은 어떻게 공유되나요?</span>
                            <i class='bx bx-chevron-down text-3xl transition-transform duration-300'></i>
                        </button>
                        <div class="faq-answer p-6 pt-0 text-gray-100 text-lg hidden">
                            <p>저희는 투명한 소통을 중요하게 생각합니다. 정기적인 회의, 주간 보고서, 그리고 전용 프로젝트 관리 도구를 통해 개발 진행 상황을 실시간으로 공유하고 피드백을 반영합니다.</p>
                        </div>
                    </div>
                    <!-- FAQ Item 4 -->
                    <div class="faq-item bg-[#1a1a2e] rounded-lg shadow-lg overflow-hidden">
                        <button class="faq-question flex justify-between items-center w-full p-6 text-left text-white text-xl font-semibold hover:bg-[#2e2e4a] transition-colors duration-300">
                            <span class="flex items-center"><i class='bx bx-question-mark text-3xl text-[#e94560] mr-4'></i> 게임 출시 후에도 지원을 받을 수 있나요?</span>
                            <i class='bx bx-chevron-down text-3xl transition-transform duration-300'></i>
                        </button>
                        <div class="faq-answer p-6 pt-0 text-gray-100 text-lg hidden">
                            <p>네, 물론입니다. 게임 출시 후에도 버그 수정, 성능 최적화, 콘텐츠 업데이트 등 지속적인 유지 보수 및 지원 서비스를 제공합니다. 장기적인 파트너십을 지향합니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-16 md:py-24 bg-[#1a1a2e] text-white">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-transparent bg-clip-text bg-gradient-to-r from-[#e94560] to-[#00bcd4]">
                    문의하기
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div class="bg-[#2e2e4a] p-8 rounded-lg shadow-lg">
                        <h3 class="text-3xl font-bold mb-6 text-[#ffeb3b]">프로젝트 상담</h3>
                        <p class="text-lg text-gray-100 mb-8">귀하의 혁신적인 게임 아이디어를 현실로 만들 준비가 되셨습니까? 지금 바로 문의하여 전문적인 상담을 받아보세요.</p>
                        
                        <form action="counseling-thankyou.php" method="POST" class="space-y-6" id="counseling-form">
                            <div>
                                <label for="counseling-name" class="block text-lg font-medium text-gray-200 mb-2">이름</label>
                                <input type="text" id="counseling-name" name="name" class="w-full p-4 bg-[#1a1a2e] border border-gray-600 rounded-lg focus:ring-2 focus:ring-[#00bcd4] focus:border-transparent outline-none text-white" placeholder="예: 홍길동" required>
                                <p class="text-red-400 text-sm mt-1 hidden" id="name-error">이름을 입력해주세요.</p>
                            </div>
                            <div>
                                <label for="counseling-email" class="block text-lg font-medium text-gray-200 mb-2">이메일</label>
                                <input type="email" id="counseling-email" name="email" class="w-full p-4 bg-[#1a1a2e] border border-gray-600 rounded-lg focus:ring-2 focus:ring-[#00bcd4] focus:border-transparent outline-none text-white" placeholder="예: yourname@example.com" required>
                                <p class="text-red-400 text-sm mt-1 hidden" id="email-error">유효한 이메일 주소를 입력해주세요.</p>
                            </div>
                            <div>
                                <label for="counseling-phone" class="block text-lg font-medium text-gray-200 mb-2">전화번호 (선택 사항)</label>
                                <input type="tel" id="counseling-phone" name="phone" class="w-full p-4 bg-[#1a1a2e] border border-gray-600 rounded-lg focus:ring-2 focus:ring-[#00bcd4] focus:border-transparent outline-none text-white" placeholder="예: 010-1234-5678">
                                <p class="text-red-400 text-sm mt-1 hidden" id="phone-error">유효한 전화번호를 입력해주세요.</p>
                            </div>
                            <div>
                                <label for="counseling-service" class="block text-lg font-medium text-gray-200 mb-2">관심 서비스</label>
                                <select id="counseling-service" name="service-name" class="w-full p-4 bg-[#1a1a2e] border border-gray-600 rounded-lg focus:ring-2 focus:ring-[#00bcd4] focus:border-transparent outline-none text-white" required>
                                    <option value="">서비스 선택</option>
                                    <option value="모바일 액션 게임 개발">모바일 액션 게임 개발</option>
                                    <option value="게임 디자인 및 기획">게임 디자인 및 기획</option>
                                    <option value="아트 및 애니메이션">아트 및 애니메이션</option>
                                    <option value="클라이언트/서버 개발">클라이언트/서버 개발</option>
                                    <option value="품질 보증 및 테스트">품질 보증 및 테스트</option>
                                    <option value="출시 후 지원 및 업데이트">출시 후 지원 및 업데이트</option>
                                    <option value="기타">기타</option>
                                </select>
                                <p class="text-red-400 text-sm mt-1 hidden" id="service-error">서비스를 선택해주세요.</p>
                            </div>
                            <div>
                                <label for="counseling-message" class="block text-lg font-medium text-gray-200 mb-2">메시지</label>
                                <textarea id="counseling-message" name="message" rows="5" class="w-full p-4 bg-[#1a1a2e] border border-gray-600 rounded-lg focus:ring-2 focus:ring-[#00bcd4] focus:border-transparent outline-none text-white" placeholder="프로젝트에 대해 자세히 설명해주세요." required></textarea>
                                <p class="text-red-400 text-sm mt-1 hidden" id="message-error">메시지를 입력해주세요.</p>
                            </div>
                            <input type="hidden" name="selected-service" id="hidden-selected-service" value="">
                            <button type="submit" class="w-full bg-[#e94560] hover:bg-red-700 text-white font-bold py-4 px-6 rounded-lg text-xl uppercase tracking-wider transition-colors duration-300 transform hover:scale-105 shadow-lg">
                                문의 보내기
                            </button>
                        </form>
                    </div>
                    
                    <div class="bg-[#2e2e4a] p-8 rounded-lg shadow-lg">
                        <h3 class="text-3xl font-bold mb-6 text-[#00bcd4]">연락처 정보</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <i class='bx bx-map text-4xl text-[#ffeb3b] mr-4 mt-1'></i>
                                <div>
                                    <p class="text-lg font-medium text-white">주소:</p>
                                    <p class="text-lg text-gray-100">서울특별시 강남구 테헤란로 427, 위워크타워 10층, 우편번호 06159, 대한민국</p>
                                    <p class="text-gray-200 text-sm">서울, 대한민국</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class='bx bx-phone text-4xl text-[#ffeb3b] mr-4 mt-1'></i>
                                <div>
                                    <p class="text-lg font-medium text-white">전화:</p>
                                    <a href="tel:+82 (2) 6000-1234" class="text-lg text-[#00bcd4] hover:underline">+82 (2) 6000-1234</a>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class='bx bx-envelope text-4xl text-[#ffeb3b] mr-4 mt-1'></i>
                                <div>
                                    <p class="text-lg font-medium text-white">이메일:</p>
                                    <a href="mailto:info@seoulgamestudio.kr" class="text-lg text-[#00bcd4] hover:underline">info@seoulgamestudio.kr</a>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class='bx bxl-whatsapp text-4xl text-[#ffeb3b] mr-4 mt-1'></i>
                                <div>
                                    <p class="text-lg font-medium text-white">WhatsApp:</p>
                                    <a href="https://wa.me/+82260001234" target="_blank" class="text-lg text-[#00bcd4] hover:underline">메시지 보내기</a>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class='bx bx-buildings text-4xl text-[#ffeb3b] mr-4 mt-1'></i>
                                <div>
                                    <p class="text-lg font-medium text-white">사업자등록번호 (OGRN):</p>
                                    <p class="text-lg text-gray-100">사업자등록번호: 123-45-67890</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#2e2e4a] text-white py-12">
        <div class="container mx-auto px-4 text-center">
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

    <script src="resources/app.js"></script>
</body>
</html>