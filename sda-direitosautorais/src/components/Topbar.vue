<template>
  <header class="topbar">
    <div class="topbar-left">
      <button id="sidebar-open-btn" class="sidebar-open-btn" title="Abrir menu">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="breadcrumb" id="breadcrumb">
        <span style="text-transform: capitalize;">{{ $route.name }}</span>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-cycle">
        <i class="fa-regular fa-calendar"></i>
        <span id="current-cycle-label">1º Trimestre 2026</span>
      </div>
      <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div style="position: relative; cursor: pointer; color: var(--text-primary);">
          <i class="fa-solid fa-bell" style="font-size: 1.2rem;"></i>
          <span style="position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%;"></span>
        </div>
      <div class="topbar-user">
        <div class="user-avatar sm" id="user-avatar-top">A</div>
      </div>
      </div>
    </div>
  </header>
</template>