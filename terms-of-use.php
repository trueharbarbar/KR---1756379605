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
<div id="termsContainer" class="policyWrapper">
    <div id="introHeader" class="policyIntro">
        <h2 class="introHeading">이용 약관</h2>
        <p class="introText">
            본 이용 약관은 서울게임스튜디오 주식회사  웹사이트(이하 "서비스" 또는 "사이트")의 이용과 관련하여 회사와 이용자 간의 권리, 의무 및 책임 사항을 규정함을 목적으로 합니다. 본 서비스에 접속하거나 이용함으로써 귀하는 본 약관에 명시된 모든 조항과 조건을 읽고 이해했으며 이에 동의함을 인정합니다. 만약 본 약관의 어떠한 조항에도 동의하지 않는 경우, 본 서비스를 이용하지 마십시오. 본 약관은 2025년 07월 08일부터 유효합니다.
        </p>
    </div>

    <div id="definitionsBlock" class="policyDefinitions">
        <h3 class="sectionHeading">제1조 (용어의 정의)</h3>
        <p class="sectionParagraph">본 약관에서 사용하는 주요 용어의 정의는 다음과 같습니다.</p>
        <ul class="definitionList">
            <li class="definitionItem">
                <p class="termName">1. "회사":</p>
                <p class="termDescription">본 서비스를 운영하고 제공하는 서울게임스튜디오 주식회사 를 의미합니다.</p>
            </li>
            <li class="definitionItem">
                <p class="termName">2. "서비스":</p>
                <p class="termDescription">회사가 웹사이트를 통해 이용자에게 제공하는 모든 온라인 기반의 정보 제공 및 기타 관련 활동을 의미합니다.</p>
            </li>
            <li class="definitionItem">
                <p class="termName">3. "이용자":</p>
                <p class="termDescription">본 약관에 따라 회사가 제공하는 서비스를 이용하는 모든 개인 또는 법인을 통칭합니다.</p>
            </li>
            <li class="definitionItem">
                <p class="termName">4. "회원":</p>
                <p class="termDescription">회사에 개인정보를 제공하고 회원 등록을 완료하여 서비스를 지속적으로 이용할 수 있는 자격을 부여받은 이용자를 의미합니다.</p>
            </li>
            <li class="definitionItem">
                <p class="termName">5. "비회원":</p>
                <p class="termDescription">회원 가입 절차 없이 회사가 제공하는 서비스를 이용하는 자를 의미합니다.</p>
            </li>
            <li class="definitionItem">
                <p class="termName">6. "게시물":</p>
                <p class="termDescription">이용자가 서비스를 이용함에 있어 서비스상에 게시한 부호, 문자, 음성, 음향, 이미지, 영상 등의 형태의 정보 일체를 의미합니다.</p>
            </li>
        </ul>
    </div>

    <div id="accountDetails" class="userAccount">
        <h3 class="sectionHeading">제2조 (회원 가입 및 계정 관리)</h3>
        <p class="sectionParagraph">
            회원 가입은 서비스를 이용하려는 자가 본 약관의 내용에 동의하고, 회사가 정한 가입 양식에 따라 개인정보를 기입하여 회원 가입을 신청하고, 회사가 이러한 신청을 승낙함으로써 완료됩니다.
        </p>
        <ul class="accountRules">
            <li class="ruleItem">
                <p class="ruleHeading">1. 가입 요건:</p>
                <p class="ruleDescription">회원 가입 시 제공하는 모든 정보는 정확하고 완전하며 최신 정보여야 합니다. 허위 정보를 기재하거나 타인의 정보를 도용하여 회원 가입을 신청하는 경우, 회사는 해당 회원에 대한 서비스 이용을 제한하거나 회원 자격을 박탈할 수 있습니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">2. 계정 보안:</p>
                <p class="ruleDescription">회원은 자신의 계정(아이디 및 비밀번호 포함)에 대한 보안을 유지할 전적인 책임이 있습니다. 회원의 부주의로 인해 발생하는 모든 손실이나 피해에 대해 회사는 어떠한 책임도 지지 않습니다. 계정 정보가 도용되거나 무단으로 사용되었음을 인지한 경우, 회원은 즉시 회사에 해당 사실을 통지하고 회사의 안내에 따라야 합니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">3. 정보 업데이트:</p>
                <p class="ruleDescription">회원은 가입 시 제공한 정보가 변경되었을 경우, 즉시 서비스 내에서 개인정보를 수정하거나 회사에 통지하여 최신 상태를 유지해야 합니다. 변경된 정보를 업데이트하지 않아 발생하는 불이익에 대해 회사는 책임지지 않습니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">4. 연령 제한:</p>
                <p class="ruleDescription">만 14세 미만의 아동은 회원 가입을 할 수 없습니다. 회사는 만 14세 미만 아동의 개인정보를 수집하지 않습니다. 서비스 이용을 위해서는 법정 대리인의 동의가 필요할 수 있습니다.</p>
            </li>
        </ul>
    </div>

    <div id="usageGuidelines" class="serviceUsage">
        <h3 class="sectionHeading">제3조 (서비스 이용)</h3>
        <p class="sectionParagraph">
            이용자는 본 약관 및 관련 법령을 준수하며 서비스를 이용해야 합니다. 회사는 서비스의 원활한 운영을 위해 이용자의 서비스 이용에 대한 특정 조건을 설정할 수 있습니다.
        </p>
        <ul class="usageRules">
            <li class="ruleItem">
                <p class="ruleHeading">1. 허용되는 사용:</p>
                <p class="ruleDescription">이용자는 개인적이고 비상업적인 목적으로 서비스를 이용할 수 있습니다. 서비스에 접속하여 정보를 탐색하고, 회사가 제공하는 기능을 사용할 수 있습니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">2. 금지되는 행위:</p>
                <p class="ruleDescription">이용자는 서비스 이용과 관련하여 다음 각 호의 행위를 하여서는 안 됩니다.</p>
                <ul class="forbiddenActions">
                    <li class="actionItem">가. 타인의 개인정보를 도용하거나 부정하게 사용하는 행위.</li>
                    <li class="actionItem">나. 서비스의 안정적인 운영을 방해하거나 시스템에 과도한 부하를 주는 행위.</li>
                    <li class="actionItem">다. 회사의 사전 승인 없이 서비스를 상업적으로 이용하는 행위.</li>
                    <li class="actionItem">라. 불법적이거나 음란한 정보를 게시하거나 유포하는 행위.</li>
                    <li class="actionItem">마. 저작권, 상표권 등 타인의 지적 재산권을 침해하는 행위.</li>
                    <li class="actionItem">바. 컴퓨터 바이러스, 악성 코드 등을 유포하여 서비스 운영을 방해하거나 타인에게 피해를 주는 행위.</li>
                    <li class="actionItem">사. 공공질서 및 미풍양속에 위반되는 내용을 유포하는 행위.</li>
                    <li class="actionItem">아. 기타 관련 법령에 위반되거나 회사의 정당한 업무를 방해하는 행위.</li>
                </ul>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">3. 서비스 변경 및 중단:</p>
                <p class="ruleDescription">회사는 서비스의 개선, 유지보수, 또는 기타 운영상의 필요에 따라 서비스의 전부 또는 일부를 변경하거나 일시적으로 중단할 수 있습니다. 이러한 변경 또는 중단 시에는 사전에 이용자에게 공지합니다. 다만, 긴급한 상황 발생 시에는 사후에 공지할 수 있습니다.</p>
            </li>
        </ul>
    </div>

    <div id="intellectualProperty" class="intellectualProperty">
        <h3 class="sectionHeading">제4조 (지적 재산권)</h3>
        <p class="sectionParagraph">
            서비스 내의 모든 콘텐츠에 대한 지적 재산권은 회사 또는 정당한 권리자에게 있습니다. 이용자는 서비스 이용을 통해 얻은 정보를 회사의 사전 승낙 없이 복제, 송신, 출판, 배포, 방송 등 기타 방법에 의하여 영리 목적으로 이용하거나 제3자에게 이용하게 하여서는 안 됩니다.
        </p>
        <ul class="ipDetails">
            <li class="ipItem">
                <p class="ipHeading">1. 서비스 콘텐츠 소유권:</p>
                <p class="ipDescription">서비스에 게시된 모든 텍스트, 그래픽, 로고, 이미지, 오디오 클립, 비디오 클립, 데이터 편집물 및 소프트웨어 등(이하 "서비스 콘텐츠")에 대한 저작권 및 기타 지적 재산권은 회사 또는 회사에 라이선스를 부여한 자에게 있습니다. 이용자는 회사의 명시적인 서면 동의 없이 서비스 콘텐츠의 전부 또는 일부를 복사, 수정, 배포, 판매, 전시, 공개적으로 수행, 파생 작업 생성, 또는 다른 방식으로 이용할 수 없습니다.</p>
            </li>
            <li class="ipItem">
                <p class="ipHeading">2. 상표권:</p>
                <p class="ipDescription">서울게임스튜디오 주식회사 의 명칭, 로고 및 기타 서비스와 관련된 모든 상표, 서비스 마크 및 그래픽은 회사의 등록 상표 또는 미등록 상표입니다. 본 약관의 어떠한 내용도 이용자에게 회사의 상표를 사용할 수 있는 권리나 라이선스를 부여하는 것으로 해석되지 않습니다.</p>
            </li>
            <li class="ipItem">
                <p class="ipHeading">3. 이용자 게시물:</p>
                <p class="ipDescription">이용자가 서비스에 게시하는 모든 게시물(텍스트, 이미지, 비디오 등)에 대한 저작권은 해당 게시물의 작성자에게 있습니다. 다만, 이용자는 서비스를 통해 게시물을 등록함으로써 회사에 해당 게시물을 서비스 운영, 홍보, 개선 등의 목적으로 사용, 복제, 수정, 배포할 수 있는 비독점적이고 무상의 영구적인 라이선스를 부여합니다. 회사는 이용자의 게시물을 상업적 목적으로 이용할 경우 사전에 이용자의 동의를 받습니다. 이용자는 타인의 지적 재산권을 침해하는 게시물을 게시해서는 안 되며, 이로 인해 발생하는 모든 법적 책임은 해당 게시물을 게시한 이용자에게 있습니다.</p>
            </li>
        </ul>
    </div>

    <div id="liabilityLimitation" class="liabilityDisclaimer">
        <h3 class="sectionHeading">제5조 (책임의 제한 및 면책)</h3>
        <p class="sectionParagraph">
            회사는 서비스와 관련하여 발생할 수 있는 특정 유형의 손해에 대해 책임을 지지 않습니다.
        </p>
        <ul class="disclaimerPoints">
            <li class="disclaimerItem">
                <p class="disclaimerHeading">1. 서비스의 중단 및 오류:</p>
                <p class="disclaimerDescription">회사는 천재지변, 전쟁, 기간통신사업자의 서비스 중단 등 불가항력적인 사유로 인해 서비스 제공이 일시적으로 중단되거나 오류가 발생한 경우, 이에 대한 책임을 면합니다. 또한, 회사는 서비스 개선을 위한 시스템 점검, 증설 및 교체 등 부득이한 사유로 발생한 서비스 중단에 대해서는 사전에 공지한 경우 책임을 면합니다.</p>
            </li>
            <li class="disclaimerItem">
                <p class="disclaimerHeading">2. 이용자의 귀책 사유:</p>
                <p class="disclaimerDescription">회사는 이용자의 귀책 사유로 인한 서비스 이용의 장애에 대하여 책임을 지지 않습니다. 이용자가 자신의 개인정보를 부주의하게 관리하거나, 타인에게 양도하여 발생한 손해에 대해서도 책임을 지지 않습니다.</p>
            </li>
            <li class="disclaimerItem">
                <p class="disclaimerHeading">3. 정보의 신뢰성:</p>
                <p class="disclaimerDescription">회사는 이용자가 서비스에 게시한 정보, 자료, 사실의 신뢰도, 정확성 등에 대해 보증하지 않으며, 이로 인해 발생한 손해에 대해 책임을 지지 않습니다. 이용자는 서비스에서 얻은 정보를 자신의 판단과 책임 하에 활용해야 합니다.</p>
            </li>
            <li class="disclaimerItem">
                <p class="disclaimerHeading">4. 제3자 링크:</p>
                <p class="disclaimerDescription">서비스 내에 포함된 제3자 웹사이트, 광고, 또는 서비스에 대한 링크는 이용자의 편의를 위한 것이며, 회사가 해당 웹사이트의 콘텐츠나 서비스의 유효성을 보증하거나 책임을 지는 것이 아닙니다. 이용자는 해당 제3자 웹사이트 이용 시 해당 웹사이트의 약관 및 정책을 확인해야 합니다.</p>
            </li>
            <li class="disclaimerItem">
                <p class="disclaimerHeading">5. 간접 손해:</p>
                <p class="disclaimerDescription">회사는 서비스 이용과 관련하여 이용자에게 발생한 어떠한 종류의 간접 손해, 특별 손해, 결과적 손해, 또는 징벌적 손해(수익 손실, 데이터 손실, 영업 중단 등)에 대해서도, 설령 그러한 손해의 가능성에 대해 사전에 통지받았을지라도 책임을 지지 않습니다.</p>
            </li>
        </ul>
    </div>

    <div id="indemnityResponsibility" class="userIndemnity">
        <h3 class="sectionHeading">제6조 (손해 배상)</h3>
        <p class="sectionParagraph">
            이용자가 본 약관의 조항을 위반하거나, 관련 법령을 위반하여 회사 또는 제3자에게 손해를 입힌 경우, 해당 이용자는 회사 또는 제3자에게 발생한 모든 손해를 배상할 책임이 있습니다. 회사가 제3자로부터 손해배상 청구 또는 소송을 당한 경우, 이용자는 회사의 면책을 위해 자신의 비용과 책임으로 이를 방어하고, 회사가 입은 모든 손해(변호사 비용 포함)를 배상해야 합니다.
        </p>
    </div>

    <div id="privacyInfo" class="dataPrivacy">
        <h3 class="sectionHeading">제7조 (개인정보 보호)</h3>
        <p class="sectionParagraph">
            회사는 "정보통신망 이용촉진 및 정보보호 등에 관한 법률" 및 "개인정보 보호법" 등 관련 법령이 정하는 바에 따라 이용자의 개인정보를 보호하기 위해 노력합니다. 개인정보의 보호 및 사용에 대해서는 관련 법령 및 회사의 개인정보처리방침이 적용됩니다.
        </p>
        <ul class="privacyDetails">
            <li class="privacyItem">
                <p class="privacyHeading">1. 개인정보의 수집 및 이용 목적:</p>
                <p class="privacyDescription">회사는 서비스 제공을 위한 회원 관리, 서비스 개발 및 개선, 마케팅 및 광고 활용, 불법 이용 방지 등을 목적으로 최소한의 개인정보를 수집 및 이용합니다. 구체적인 수집 항목 및 이용 목적은 별도의 개인정보처리방침을 통해 상세히 안내합니다.</p>
            </li>
            <li class="privacyItem">
                <p class="privacyHeading">2. 개인정보의 보유 및 이용 기간:</p>
                <p class="privacyDescription">이용자의 개인정보는 원칙적으로 개인정보의 수집 및 이용 목적이 달성되면 지체 없이 파기합니다. 다만, 관련 법령에 따라 보존할 필요가 있는 경우, 해당 법령에서 정한 기간 동안 개인정보를 보존합니다.</p>
            </li>
            <li class="privacyItem">
                <p class="privacyHeading">3. 개인정보의 안전성 확보 조치:</p>
                <p class="privacyDescription">회사는 이용자의 개인정보를 처리함에 있어 개인정보가 분실, 도난, 유출, 변조 또는 훼손되지 않도록 기술적, 관리적, 물리적 안전성 확보 조치를 취하고 있습니다. 여기에는 내부 관리 계획 수립, 암호화, 접근 통제 시스템 운영 등이 포함됩니다.</p>
            </li>
            <li class="privacyItem">
                <p class="privacyHeading">4. 이용자의 권리:</p>
                <p class="privacyDescription">이용자는 언제든지 자신의 개인정보에 대해 열람, 정정, 삭제, 처리 정지를 요구할 수 있습니다. 이러한 권리 행사는 회사에 서면, 전화, 이메일 등을 통해 요청할 수 있으며, 회사는 이에 대해 지체 없이 조치합니다.</p>
            </li>
            <li class="privacyItem">
                <p class="privacyHeading">5. 개인정보의 제3자 제공 및 위탁:</p>
                <p class="privacyDescription">회사는 이용자의 동의 없이 개인정보를 외부에 제공하지 않습니다. 다만, 서비스 제공을 위해 필요한 경우에 한하여 개인정보 처리 업무를 외부에 위탁할 수 있으며, 이 경우 위탁 계약 시 개인정보보호 관련 법규의 준수, 개인정보에 관한 비밀유지, 제3자 제공 금지 및 사고 시의 책임 부담 등을 명확히 규정하고 해당 계약 내용을 서면 또는 전자적으로 보관합니다.</p>
            </li>
            <li class="privacyItem">
                <p class="privacyHeading">6. 개인정보보호 책임자:</p>
                <p class="privacyDescription">회사는 개인정보 처리에 관한 업무를 총괄하고 개인정보 처리와 관련한 이용자의 불만 처리 및 피해 구제 등을 위하여 다음과 같이 개인정보보호 책임자를 지정하고 있습니다.</p>
                <ul class="contactInfoList">
                    <li class="contactDetail">
                        <span class="contactLabel">이메일:</span>
                        <span class="contactValue">info@seoulgamestudio.kr</span>
                    </li>
                    <li class="contactDetail">
                        <span class="contactLabel">전화번호:</span>
                        <span class="contactValue">+82 (2) 6000-1234</span>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <div id="termsAmendment" class="termsAmendment">
        <h3 class="sectionHeading">제8조 (약관의 변경)</h3>
        <p class="sectionParagraph">
            회사는 "약관의 규제에 관한 법률", "정보통신망 이용촉진 및 정보보호 등에 관한 법률" 등 관련 법령을 위배하지 않는 범위에서 본 약관을 개정할 수 있습니다.
        </p>
        <ul class="amendmentRules">
            <li class="ruleItem">
                <p class="ruleHeading">1. 변경 절차:</p>
                <p class="ruleDescription">회사가 약관을 개정할 경우에는 적용 일자 및 개정 사유를 명시하여 현행 약관과 함께 서비스 초기 화면 또는 연결 화면에 그 적용 일자 7일 전부터 적용 일자 전일까지 공지합니다. 다만, 이용자에게 불리하게 약관 내용을 변경하는 경우에는 최소한 30일 이상의 사전 유예 기간을 두고 공지합니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">2. 변경에 대한 동의:</p>
                <p class="ruleDescription">회사가 전항에 따라 개정 약관을 공지하면서 이용자에게 일정 기간 내에 의사 표시를 하지 않으면 약관 변경에 동의한 것으로 본다는 뜻을 명확하게 공지하였음에도 이용자가 명시적으로 거부 의사를 표시하지 아니한 경우, 이용자가 개정 약관에 동의한 것으로 봅니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">3. 변경에 대한 거부:</p>
                <p class="ruleDescription">이용자가 개정 약관의 적용에 동의하지 않는 경우, 회사는 개정 약관의 내용을 적용할 수 없으며, 이 경우 이용자는 이용 계약을 해지할 수 있습니다. 다만, 기존 약관을 적용할 수 없는 특별한 사정이 있는 경우에는 회사는 이용 계약을 해지할 수 있습니다.</p>
            </li>
        </ul>
    </div>

    <div id="terminationPolicy" class="contractTermination">
        <h3 class="sectionHeading">제9조 (계약 해지 및 이용 제한)</h3>
        <p class="sectionParagraph">
            이용자는 언제든지 서비스 이용 계약 해지를 요청할 수 있으며, 회사는 관련 법령이 정하는 바에 따라 이를 즉시 처리합니다.
        </p>
        <ul class="terminationReasons">
            <li class="reasonItem">
                <p class="reasonHeading">1. 이용자의 해지:</p>
                <p class="reasonDescription">회원은 언제든지 회사에 서비스 이용 계약 해지를 요청할 수 있으며, 회사는 관련 법령 등이 정하는 바에 따라 이를 즉시 처리합니다. 회원 탈퇴 시, 관련 법령 및 개인정보처리방침에 따라 회사가 보유해야 하는 정보를 제외하고는 회원의 모든 정보는 삭제됩니다.</p>
            </li>
            <li class="reasonItem">
                <p class="reasonHeading">2. 회사의 해지 및 이용 제한:</p>
                <p class="reasonDescription">회사는 이용자가 다음 각 호의 사유에 해당하는 경우, 사전 통보 없이 서비스 이용 계약을 해지하거나 서비스 이용을 제한할 수 있습니다.</p>
                <ul class="restrictionCauses">
                    <li class="causeItem">가. 본 약관의 중요한 의무를 위반하거나, 위반 행위가 시정되지 않는 경우.</li>
                    <li class="causeItem">나. 타인의 명의를 도용하여 회원 가입을 한 경우.</li>
                    <li class="causeItem">다. 서비스의 정상적인 운영을 방해하거나 시스템에 심각한 장애를 초래하는 경우.</li>
                    <li class="causeItem">라. 불법적인 프로그램의 사용, 시스템 조작 등 부정한 방법으로 서비스를 이용하는 경우.</li>
                    <li class="causeItem">마. 기타 관련 법령을 위반하거나 공공질서 및 미풍양속에 위배되는 행위를 하는 경우.</li>
                </ul>
                <p class="reasonDescription">회사가 이용 계약을 해지하거나 서비스 이용을 제한하는 경우, 회사는 이메일 또는 기타 유효한 수단을 통해 해당 이용자에게 통지합니다. 이용자는 회사의 조치에 대해 이의를 제기할 수 있으며, 회사는 이용자의 이의가 정당하다고 판단하는 경우 즉시 서비스 이용을 재개합니다.</p>
            </li>
        </ul>
    </div>

    <div id="disputeResolution" class="legalDisputes">
        <h3 class="sectionHeading">제10조 (준거법 및 분쟁 해결)</h3>
        <p class="sectionParagraph">
            본 약관의 해석 및 회사와 이용자 간의 분쟁에 대해서는 대한민국의 법률이 적용됩니다.
        </p>
        <ul class="disputeRules">
            <li class="ruleItem">
                <p class="ruleHeading">1. 분쟁의 발생:</p>
                <p class="ruleDescription">서비스 이용과 관련하여 회사와 이용자 사이에 분쟁이 발생한 경우, 회사와 이용자는 상호 협의하여 원만하게 해결하기 위해 노력합니다.</p>
            </li>
            <li class="ruleItem">
                <p class="ruleHeading">2. 재판 관할:</p>
                <p class="ruleDescription">제1항의 협의에도 불구하고 분쟁이 해결되지 않아 소송이 제기될 경우, 회사의 본사 소재지를 관할하는 법원을 전속 관할 법원으로 합니다.</p>
            </li>
        </ul>
    </div>

    <div id="miscellaneousProvisions" class="otherProvisions">
        <h3 class="sectionHeading">제11조 (기타)</h3>
        <ul class="miscList">
            <li class="miscItem">
                <p class="miscHeading">1. 약관의 분리 가능성:</p>
                <p class="miscDescription">본 약관의 특정 조항이 관련 법률에 따라 무효이거나 시행할 수 없게 되는 경우에도, 해당 조항의 무효 또는 비시행은 본 약관의 나머지 조항들의 유효성 및 시행 가능성에 영향을 미치지 않습니다.</p>
            </li>
            <li class="miscItem">
                <p class="miscHeading">2. 완전 합의:</p>
                <p class="miscDescription">본 약관은 서비스 이용과 관련하여 회사와 이용자 간의 완전한 합의를 구성하며, 이전의 모든 구두 또는 서면 합의, 의사소통 및 제안을 대체합니다.</p>
            </li>
            <li class="miscItem">
                <p class="miscHeading">3. 권리 포기:</p>
                <p class="miscDescription">회사가 본 약관의 특정 조항에 대한 권리를 행사하지 않거나 시행을 지연한다고 해서 해당 권리의 포기로 간주되지 않으며, 해당 권리의 부분적 또는 단일 행사도 다른 권리의 행사 또는 추가적인 권리 행사를 방해하지 않습니다.</p>
            </li>
            <li class="miscItem">
                <p class="miscHeading">4. 연락처:</p>
                <p class="miscDescription">본 약관 또는 서비스에 대한 문의 사항이 있는 경우, 아래 연락처로 문의하시기 바랍니다.</p>
                <ul class="contactDetailsList">
                    <li class="contactPoint">
                        <span class="contactLabel">회사명:</span>
                        <span class="contactValue">서울게임스튜디오 주식회사 </span>
                    </li>
                    <li class="contactPoint">
                        <span class="contactLabel">주소:</span>
                        <span class="contactValue">서울특별시 강남구 테헤란로 427, 위워크타워 10층, 우편번호 06159, 대한민국</span>
                    </li>
                    <li class="contactPoint">
                        <span class="contactLabel">이메일:</span>
                        <span class="contactValue">info@seoulgamestudio.kr</span>
                    </li>
                    <li class="contactPoint">
                        <span class="contactLabel">전화번호:</span>
                        <span class="contactValue">+82 (2) 6000-1234</span>
                    </li>
                </ul>
            </li>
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