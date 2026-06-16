<template>
  <q-item
    :to="route"
    exact
    clickable
    v-ripple
    class="menu-item"
    :class="{ 'menu-item--active': active }"
    :style="active ? activeStyle : ''"
  >
    <q-item-section avatar style="min-width: unset; padding-right: 0;">
      <div class="menu-item__icon-wrap" :class="iconClass">
        <q-icon :name="icon" />
      </div>
    </q-item-section>

    <q-item-section v-if="!mini">
      <div class="menu-item__label">{{ label }}</div>
    </q-item-section>

    <q-item-section v-if="!mini && badge" side>
      <span class="menu-item__badge">{{ badge }}</span>
    </q-item-section>

    <!-- Tooltip when mini -->
    <q-tooltip v-if="mini" anchor="center right" self="center left" :offset="[8, 0]"
      style="background: #1e293b; color: rgba(255,255,255,0.9); font-size: 13px; border-radius: 8px;"
    >
      {{ label }}
    </q-tooltip>
  </q-item>
</template>

<script setup>
defineProps({
  label:     { type: String, required: true },
  icon:      { type: String, required: true },
  iconClass: { type: String, default: '' },
  route:     { type: String, required: true },
  badge:     { type: String, default: '' },
  mini:      { type: Boolean, default: false },
  active:    { type: Boolean, default: false },
})

const activeStyle = 'background: rgba(99,102,241,0.12); color: #fff;'
</script>
