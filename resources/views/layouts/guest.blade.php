<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="cosmic-theme">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Sitara') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link href="/img/logo.svg" rel="icon">

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    :root {
      --night-bg-from: #0f172a;
      --night-bg-to: #1e293b;
      --night-card-bg: rgba(17, 25, 40, 0.75);
      --night-text: #ffffff;
      --night-accent: #64ffda;
      --night-accent-gradient: linear-gradient(90deg, #0d9488, #64ffda);

      --day-bg-from: #e0f2fe;
      --day-bg-to: #bae6fd;
      --day-card-bg: rgba(255, 255, 255, 0.75);
      --day-text: #0f172a;
      --day-accent: #0284c7;
      --day-accent-gradient: linear-gradient(90deg, #0284c7, #38bdf8);
    }

    .cosmic-theme {
      --bg-from: var(--night-bg-from);
      --bg-to: var(--night-bg-to);
      --card-bg: var(--night-card-bg);
      --card-border: rgba(255, 255, 255, 0.1);
      --text-color: var(--night-text);
      --text-secondary: rgba(255, 255, 255, 0.6);
      --accent-color: var(--night-accent);
      --accent-gradient: var(--night-accent-gradient);
      --shadow-color: rgba(0, 0, 0, 0.3);
    }

    .cosmic-theme.day-mode {
      --bg-from: var(--day-bg-from);
      --bg-to: var(--day-bg-to);
      --card-bg: var(--day-card-bg);
      --card-border: rgba(255, 255, 255, 0.5);
      --text-color: var(--day-text);
      --text-secondary: rgba(15, 23, 42, 0.6);
      --accent-color: var(--day-accent);
      --accent-gradient: var(--day-accent-gradient);
      --shadow-color: rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Space Grotesk', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, var(--bg-from), var(--bg-to));
      color: var(--text-color);
      overflow-x: hidden;
      transition: background 0.5s ease;
    }

    .cosmic-container {
      position: relative;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      overflow: hidden;
    }

    /* Stars effect - optimized */
    .stars {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }

    .star {
      position: absolute;
      width: 2px;
      height: 2px;
      background-color: #fff;
      border-radius: 50%;
      opacity: 0;
      animation: twinkle var(--duration) ease infinite;
      animation-delay: var(--delay);
      will-change: opacity, transform;
    }

    .reduced-animations .star {
      display: none;
    }

    @keyframes twinkle {

      0%,
      100% {
        opacity: 0;
        transform: scale(0.5);
      }

      50% {
        opacity: 1;
        transform: scale(1);
      }
    }

    /* Sun, clouds and birds - Day mode */
    .sun {
      position: absolute;
      width: 100px;
      height: 100px;
      background: radial-gradient(circle at center, #ffeb3b, #ff9800);
      border-radius: 50%;
      top: 100px;
      right: 150px;
      box-shadow: 0 0 40px rgba(255, 235, 59, 0.8);
      opacity: 0;
      transition: opacity 0.5s ease;
    }

    .day-mode .sun {
      opacity: 1;
    }

    .cloud {
      position: absolute;
      background-color: white;
      border-radius: 50px;
      opacity: 0;
      transition: opacity 0.5s ease, transform 20s linear;
    }

    .cloud::before,
    .cloud::after {
      content: '';
      position: absolute;
      background-color: white;
      border-radius: 50%;
    }

    .cloud-1 {
      width: 100px;
      height: 40px;
      top: 150px;
      left: -150px;
      animation: cloud-move 30s linear infinite;
    }

    .cloud-1::before {
      width: 50px;
      height: 50px;
      top: -25px;
      left: 15px;
    }

    .cloud-1::after {
      width: 60px;
      height: 60px;
      top: -30px;
      right: 15px;
    }

    .cloud-2 {
      width: 120px;
      height: 45px;
      top: 80px;
      left: -200px;
      animation: cloud-move 40s linear infinite;
      animation-delay: 5s;
    }

    .cloud-2::before {
      width: 55px;
      height: 55px;
      top: -30px;
      left: 20px;
    }

    .cloud-2::after {
      width: 70px;
      height: 70px;
      top: -35px;
      right: 20px;
    }

    .day-mode .cloud {
      opacity: 0.9;
    }

    .reduced-animations .cloud {
      animation-duration: 120s !important;
    }

    @keyframes cloud-move {
      0% {
        transform: translateX(0);
      }

      100% {
        transform: translateX(calc(100vw + 200px));
      }
    }

    .bird {
      position: absolute;
      opacity: 0;
      transition: opacity 0.5s ease;
    }

    .bird svg {
      width: 30px;
      height: 20px;
      fill: #333;
    }

    .bird-1 {
      top: 120px;
      left: -50px;
      animation: bird-fly-1 25s linear infinite;
    }

    .bird-2 {
      top: 180px;
      left: -30px;
      animation: bird-fly-2 30s linear infinite;
      animation-delay: 3s;
    }

    .day-mode .bird {
      opacity: 1;
    }

    .reduced-animations .bird {
      animation-duration: 60s !important;
    }

    @keyframes bird-fly-1 {
      0% {
        transform: translateX(0) translateY(0);
      }

      25% {
        transform: translateX(25vw) translateY(20px);
      }

      50% {
        transform: translateX(50vw) translateY(-20px);
      }

      75% {
        transform: translateX(75vw) translateY(10px);
      }

      100% {
        transform: translateX(calc(100vw + 50px)) translateY(0);
      }
    }

    @keyframes bird-fly-2 {
      0% {
        transform: translateX(0) translateY(0) scale(0.8);
      }

      30% {
        transform: translateX(30vw) translateY(-15px) scale(0.8);
      }

      60% {
        transform: translateX(60vw) translateY(25px) scale(0.8);
      }

      100% {
        transform: translateX(calc(100vw + 30px)) translateY(0) scale(0.8);
      }
    }

    /* Orbital path around the card */
    .orbital-path {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 550px;
      height: 550px;
      border: 1px dashed rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      animation: rotate 60s linear infinite;
      opacity: 1;
      transition: opacity 0.5s ease, border-color 0.5s ease;
      will-change: transform;
    }

    .reduced-animations .orbital-path {
      animation: rotate 120s linear infinite;
    }

    .day-mode .orbital-path {
      opacity: 0.5;
      border-color: rgba(15, 23, 42, 0.1);
    }

    .planet {
      position: absolute;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      transform: translate(-50%, -50%);
      animation: glow 4s ease-in-out infinite alternate;
      transition: background 0.5s ease, box-shadow 0.5s ease;
      will-change: transform, box-shadow;
    }

    .reduced-animations .planet {
      animation: none;
      box-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
    }

    .planet.p1 {
      background: radial-gradient(circle at 30% 30%, #64ffda, #1affb2);
      top: 25%;
      left: 90%;
    }

    .day-mode .planet.p1 {
      background: radial-gradient(circle at 30% 30%, #0284c7, #0ea5e9);
    }

    .planet.p2 {
      background: radial-gradient(circle at 30% 30%, #FFB6C1, #FF69B4);
      top: 75%;
      left: 10%;
      width: 28px;
      height: 28px;
    }

    .day-mode .planet.p2 {
      background: radial-gradient(circle at 30% 30%, #f43f5e, #e11d48);
    }

    .planet.p3 {
      background: radial-gradient(circle at 30% 30%, #FFA500, #FF4500);
      top: 50%;
      left: 95%;
      width: 15px;
      height: 15px;
    }

    .day-mode .planet.p3 {
      background: radial-gradient(circle at 30% 30%, #f59e0b, #d97706);
    }

    @keyframes glow {

      0%,
      100% {
        box-shadow: 0 0 10px 2px rgba(255, 255, 255, 0.3);
      }

      50% {
        box-shadow: 0 0 20px 5px rgba(255, 255, 255, 0.5);
      }
    }

    .day-mode .planet {
      animation-name: day-glow;
    }

    @keyframes day-glow {

      0%,
      100% {
        box-shadow: 0 0 10px 2px rgba(15, 23, 42, 0.2);
      }

      50% {
        box-shadow: 0 0 20px 5px rgba(15, 23, 42, 0.3);
      }
    }

    @keyframes rotate {
      0% {
        transform: translate(-50%, -50%) rotate(0deg);
      }

      100% {
        transform: translate(-50%, -50%) rotate(360deg);
      }
    }

    /* Meteor animation */
    .meteor {
      position: absolute;
      top: 0;
      left: 0;
      width: 60px;
      height: 2px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0), #fff 50%, rgba(255, 255, 255, 0));
      transform: rotate(-45deg);
      animation: meteor var(--duration) linear infinite;
      animation-delay: var(--delay);
      opacity: 1;
      transition: opacity 0.5s ease;
      will-change: transform, opacity;
    }

    .reduced-animations .meteor {
      display: none;
    }

    .day-mode .meteor {
      opacity: 0;
    }

    @keyframes meteor {
      0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
        opacity: 1;
      }

      70%,
      100% {
        transform: translateX(calc(100vw)) translateY(calc(100vh)) rotate(45deg);
        opacity: 0;
      }
    }

    /* Login card */
    .cosmic-card {
      position: relative;
      width: 100%;
      max-width: 400px;
      background: var(--card-bg);
      border-radius: 20px;
      padding: 40px;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--card-border);
      box-shadow: 0 8px 32px var(--shadow-color);
      z-index: 10;
      overflow: hidden;
      transform: perspective(1000px) rotateX(0deg);
      transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .cosmic-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.03), transparent);
      transform: rotate(45deg);
      pointer-events: none;
    }

    .cosmic-card:hover {
      transform: perspective(1000px) rotateX(5deg);
    }

    .reduced-animations .cosmic-card:hover {
      transform: none;
    }

    /* Theme toggle */
    .theme-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 60px;
      height: 30px;
      background-color: rgba(0, 0, 0, 0.2);
      border-radius: 30px;
      cursor: pointer;
      z-index: 100;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      padding: 0 5px;
      border: 1px solid var(--card-border);
    }

    .day-mode .theme-toggle {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .toggle-handle {
      position: absolute;
      width: 22px;
      height: 22px;
      background-color: #fff;
      border-radius: 50%;
      left: 4px;
      transition: all 0.3s ease;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .day-mode .toggle-handle {
      left: 34px;
      background-color: #f59e0b;
    }

    .toggle-icon {
      display: block;
      width: 14px;
      height: 14px;
      transition: opacity 0.3s ease;
    }

    .moon-icon {
      opacity: 1;
    }

    .sun-icon {
      opacity: 0;
      position: absolute;
    }

    .day-mode .moon-icon {
      opacity: 0;
    }

    .day-mode .sun-icon {
      opacity: 1;
    }

    /* Cursor follower */
    .cursor-follower {
      position: fixed;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(100, 255, 218, 0.1) 0%, rgba(100, 255, 218, 0) 70%);
      transform: translate(-50%, -50%);
      pointer-events: none;
      z-index: 9999;
      opacity: 0;
      transition: all 0.3s ease;
      will-change: transform;
    }

    .reduced-animations .cursor-follower {
      display: none;
    }

    .day-mode .cursor-follower {
      background: radial-gradient(circle, rgba(2, 132, 199, 0.1) 0%, rgba(2, 132, 199, 0) 70%);
    }

    /* Performance toggle */
    .performance-toggle {
      position: absolute;
      top: 20px;
      right: 90px;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background-color: rgba(0, 0, 0, 0.2);
      cursor: pointer;
      z-index: 100;
      display: flex;
      justify-content: center;
      align-items: center;
      color: rgba(255, 255, 255, 0.7);
      transition: all 0.3s ease;
      border: 1px solid var(--card-border);
    }

    .day-mode .performance-toggle {
      background-color: rgba(255, 255, 255, 0.2);
      color: rgba(2, 132, 199, 0.7);
    }

    .performance-toggle:hover {
      transform: scale(1.1);
      color: var(--accent-color);
    }

    .performance-message {
      position: fixed;
      top: 60px;
      right: 20px;
      padding: 8px 12px;
      border-radius: 4px;
      font-size: 12px;
      z-index: 100;
      animation: message-fade 2s ease forwards;
    }

    .performance-message.enabled {
      background-color: rgba(0, 0, 0, 0.6);
      color: #fff;
    }

    .performance-message.disabled {
      background-color: rgba(var(--accent-color), 0.2);
      color: var(--accent-color);
    }

    @keyframes message-fade {
      0% {
        opacity: 0;
        transform: translateY(-10px);
      }

      10% {
        opacity: 1;
        transform: translateY(0);
      }

      90% {
        opacity: 1;
        transform: translateY(0);
      }

      100% {
        opacity: 0;
        transform: translateY(-10px);
      }
    }

    /* Dropdown fixes for dark mode */
    select {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 0.5rem center;
      background-repeat: no-repeat;
      background-size: 1.5em 1.5em;
      padding-right: 2.5rem;
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      font-size: 0.875rem;
    }

    .day-mode select {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    }

    select option {
      background-color: var(--bg-from);
      color: var(--text-color);
      font-size: 0.875rem;
      padding: 8px;
    }

    .day-mode select option {
      background-color: #fff;
      color: #0f172a;
    }

    @media (max-width: 768px) {

      select,
      select option {
        font-size: 0.8125rem;
      }
    }

    /* Version tag */
    .version-tag {
      font-size: 0.625rem;
      opacity: 0.6;
      margin-top: -5px;
      display: block;
      text-align: center;
    }
  </style>
</head>

<body>
  <div class="cosmic-container">
    <div class="stars" id="stars"></div>

    <!-- Sun, clouds and birds (visible in day mode) -->
    <div class="sun"></div>
    <div class="cloud cloud-1"></div>
    <div class="cloud cloud-2"></div>
    <div class="bird bird-1">
      <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M7.023 15.273c-3.591 0-6.768-2.81-6.99-6.496a.5.5 0 0 1 .84-.357C2.369 10.204 4.21 11.468 6.12 11.468a6.34 6.34 0 0 0 3.351-.972.5.5 0 0 1 .54.836 7.35 7.35 0 0 1-3.89 1.136c-.032 0-.064 0-.097-.001a7.23 7.23 0 0 0 .961 1.896.5.5 0 0 1-.962.91Zm11.736-3.753a.5.5 0 0 0-.76.216c-2.256 6.678-8.605 11.25-15.755 11.494a.5.5 0 0 0-.48.519.5.5 0 0 0 .52.481c7.642-.257 14.418-5.131 16.84-12.195a.5.5 0 0 0-.229-.539.496.496 0 0 0-.136.024Z" />
      </svg>
    </div>
    <div class="bird bird-2">
      <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M7.023 15.273c-3.591 0-6.768-2.81-6.99-6.496a.5.5 0 0 1 .84-.357C2.369 10.204 4.21 11.468 6.12 11.468a6.34 6.34 0 0 0 3.351-.972.5.5 0 0 1 .54.836 7.35 7.35 0 0 1-3.89 1.136c-.032 0-.064 0-.097-.001a7.23 7.23 0 0 0 .961 1.896.5.5 0 0 1-.962.91Zm11.736-3.753a.5.5 0 0 0-.76.216c-2.256 6.678-8.605 11.25-15.755 11.494a.5.5 0 0 0-.48.519.5.5 0 0 0 .52.481c7.642-.257 14.418-5.131 16.84-12.195a.5.5 0 0 0-.229-.539.496.496 0 0 0-.136.024Z" />
      </svg>
    </div>

    <!-- Orbital paths with planets -->
    <div class="orbital-path">
      <div class="planet p1"></div>
      <div class="planet p2"></div>
      <div class="planet p3"></div>
    </div>

    <!-- Theme toggle button -->
    <div class="theme-toggle" id="themeToggle" title="Ubah tema terang/gelap">
      <div class="toggle-handle">
        <svg class="toggle-icon moon-icon" viewBox="0 0 24 24" fill="currentColor">
          <path
            d="M12 3a9 9 0 1 0 9 9c0-.46-.04-.92-.1-1.36a5.389 5.389 0 0 1-4.4 2.26 5.403 5.403 0 0 1-3.14-9.8c-.44-.06-.9-.1-1.36-.1z">
          </path>
        </svg>
        <svg class="toggle-icon sun-icon" viewBox="0 0 24 24" fill="currentColor">
          <path
            d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0-5a1 1 0 0 0 1-1V1a1 1 0 0 0-2 0v1a1 1 0 0 0 1 1zm0 19a1 1 0 0 0-1 1v1a1 1 0 0 0 2 0v-1a1 1 0 0 0-1-1zm-8-8H1a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2zm16 0h-2a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2zM5.63 5.63a1 1 0 0 0-1.41 0L2.79 7.05a1 1 0 0 0 1.41 1.41l1.42-1.42a1 1 0 0 0 0-1.41zm12 12a1 1 0 0 0-1.41 0l-1.42 1.42a1 1 0 1 0 1.41 1.41l1.42-1.42a1 1 0 0 0 0-1.41zm-1.41-12a1 1 0 0 0 1.41 0 1 1 0 0 0 0-1.41L16.2 2.79A1 1 0 0 0 14.79 4.2l1.42 1.42zm-12 12a1 1 0 0 0 1.41 0 1 1 0 0 0 0-1.41L4.2 14.8a1 1 0 0 0-1.41 1.41l1.42 1.42z">
          </path>
        </svg>
      </div>
    </div>

    <!-- Performance toggle button -->
    <div class="performance-toggle" id="performanceToggle" title="Kurangi animasi">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2">
        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
      </svg>
    </div>

    <div class="cursor-follower" id="cursorFollower"></div>

    {{ $slot }}
  </div>

  <script>
    // Detect low performance device
    function detectLowPerformanceDevice() {
      // Check for connection info
      if ('connection' in navigator &&
        (navigator.connection.saveData ||
          navigator.connection.effectiveType.includes('2g'))) {
        return true;
      }

      // Check for mobile device
      const userAgent = navigator.userAgent;
      if (/Android/.test(userAgent) && !(/Chrome\/[.0-9]* Mobile/.test(userAgent))) {
        return true;
      }

      return false;
    }

    // Create stars - optimized
    function createStars() {
      const stars = document.getElementById('stars');
      if (!stars) return;

      const starCount = 70; // Reduced from 150
      stars.innerHTML = '';

      for (let i = 0; i < starCount; i++) {
        const star = document.createElement('div');
        star.classList.add('star');

        // Random position
        const x = Math.random() * 100;
        const y = Math.random() * 100;

        star.style.left = `${x}%`;
        star.style.top = `${y}%`;

        // Random animation duration and delay
        const duration = Math.random() * 4 + 3; // 3-7 seconds
        const delay = Math.random() * 5; // 0-5 seconds

        star.style.setProperty('--duration', `${duration}s`);
        star.style.setProperty('--delay', `${delay}s`);

        stars.appendChild(star);
      }
    }

    // Create meteors - optimized
    function createMeteors() {
      const container = document.querySelector('.cosmic-container');
      if (!container) return;

      // Remove existing meteors
      document.querySelectorAll('.meteor').forEach(meteor => meteor.remove());

      const meteorCount = 3; // Reduced from 5

      for (let i = 0; i < meteorCount; i++) {
        const meteor = document.createElement('div');
        meteor.classList.add('meteor');

        // Random position
        const x = Math.random() * 100;
        const y = Math.random() * 100;

        meteor.style.left = `${x}%`;
        meteor.style.top = `${y}%`;

        // Random animation duration and delay
        const duration = Math.random() * 3 + 5; // 5-8 seconds
        const delay = Math.random() * 15; // 0-15 seconds

        meteor.style.setProperty('--duration', `${duration}s`);
        meteor.style.setProperty('--delay', `${delay}s`);

        container.appendChild(meteor);
      }
    }

    // Cursor follower - optimized
    function initCursorFollower() {
      const cursorFollower = document.getElementById('cursorFollower');
      if (!cursorFollower || document.documentElement.classList.contains('reduced-animations')) return;

      let cursorTimeout;

      document.addEventListener('mousemove', function(e) {
        cursorFollower.style.opacity = '1';
        cursorFollower.style.left = `${e.clientX}px`;
        cursorFollower.style.top = `${e.clientY}px`;

        // Clear existing timeout
        clearTimeout(cursorTimeout);

        // Set a new timeout to hide the cursor follower after inactivity
        cursorTimeout = setTimeout(() => {
          cursorFollower.style.opacity = '0';
        }, 3000);
      });

      // Enlarge on hover over interactive elements
      const interactiveElements = document.querySelectorAll(
        '.form-input, .cosmic-btn, a, input[type="checkbox"], button, select');

      interactiveElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
          if (!document.documentElement.classList.contains('reduced-animations')) {
            cursorFollower.style.width = '200px';
            cursorFollower.style.height = '200px';
          }
        });

        element.addEventListener('mouseleave', function() {
          if (!document.documentElement.classList.contains('reduced-animations')) {
            cursorFollower.style.width = '150px';
            cursorFollower.style.height = '150px';
          }
        });
      });
    }

    // Theme toggle
    function initThemeToggle() {
      const themeToggle = document.getElementById('themeToggle');
      if (!themeToggle) return;

      const htmlElement = document.documentElement;

      // Check if theme preference is saved in localStorage
      const savedTheme = localStorage.getItem('cosmic-theme');
      if (savedTheme === 'day') {
        htmlElement.classList.add('day-mode');
      }

      themeToggle.addEventListener('click', function() {
        htmlElement.classList.toggle('day-mode');

        // Save theme preference
        const isDayMode = htmlElement.classList.contains('day-mode');
        localStorage.setItem('cosmic-theme', isDayMode ? 'day' : 'night');
      });
    }

    // Performance toggle
    function initPerformanceToggle() {
      const performanceToggle = document.getElementById('performanceToggle');
      if (!performanceToggle) return;

      const htmlElement = document.documentElement;

      // Load saved preference
      if (localStorage.getItem('reduced-animations') === 'true') {
        htmlElement.classList.add('reduced-animations');
      }

      performanceToggle.addEventListener('click', function() {
        htmlElement.classList.toggle('reduced-animations');

        // Save preference
        localStorage.setItem('reduced-animations',
          htmlElement.classList.contains('reduced-animations'));

        // Notify user
        const isReduced = htmlElement.classList.contains('reduced-animations');
        const message = document.createElement('div');
        message.className = 'performance-message ' + (isReduced ? 'enabled' : 'disabled');
        message.textContent = isReduced ? 'Mode hemat daya aktif' : 'Mode animasi penuh aktif';
        document.body.appendChild(message);

        setTimeout(() => message.remove(), 2000);

        // Recreate effects based on new setting
        if (!isReduced) {
          createStars();
          createMeteors();
          initCursorFollower();
        }
      });
    }

    // Pause animations when tab not visible
    document.addEventListener('visibilitychange', function() {
      const animations = document.querySelectorAll('.star, .meteor, .planet, .orbital-path, .cloud, .bird');
      if (document.hidden) {
        animations.forEach(el => el.style.animationPlayState = 'paused');
      } else {
        animations.forEach(el => el.style.animationPlayState = 'running');
      }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      // Auto-detect low performance and enable reduced animations
      if (detectLowPerformanceDevice()) {
        document.documentElement.classList.add('reduced-animations');
        console.log('Perangkat performa rendah terdeteksi, mengaktifkan mode hemat daya.');
      }

      createStars();
      createMeteors();
      initCursorFollower();
      initThemeToggle();
      initPerformanceToggle();

      // Form input interactions
      const formInputs = document.querySelectorAll('.form-input');
      formInputs.forEach(input => {
        if (input.value) {
          input.classList.add('has-content');
        }

        input.addEventListener('input', function() {
          if (this.value) {
            this.classList.add('has-content');
          } else {
            this.classList.remove('has-content');
          }
        });
      });

      // Particles effect for buttons
      const buttons = document.querySelectorAll('.cosmic-btn');
      buttons.forEach(button => {
        button.addEventListener('mouseenter', createButtonParticles);
      });
    });

    function createButtonParticles() {
      // Skip if reduced animations is active
      if (document.documentElement.classList.contains('reduced-animations')) return;

      const btnParticles = this.querySelector('.btn-particles');
      if (!btnParticles) return;

      // Clear previous particles
      btnParticles.innerHTML = '';

      const particleCount = 10;

      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('span');
        particle.classList.add('btn-particle');

        // Random position
        const x = Math.random() * 100;

        particle.style.left = `${x}%`;
        particle.style.animationDelay = `${Math.random() * 0.2}s`;

        btnParticles.appendChild(particle);
      }
    }
  </script>
</body>

</html>