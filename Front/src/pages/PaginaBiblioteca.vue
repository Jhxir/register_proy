<template>
  <q-page class="page-wrapper">
    <div class="fade-in-up" style="margin-bottom: 24px;">
      <div class="page-title">Biblioteca</div>
      <div class="page-subtitle">{{ books.length }} títulos disponibles</div>
    </div>
    <div class="row q-col-gutter-md">
      <div class="col-12 col-sm-6 col-lg-3 fade-in-up" v-for="(b, i) in books" :key="b.id" :class="`delay-${i+1}`">
        <q-card flat class="content-card" style="height: 100%;">
          <q-card-section>
            <div style="height: 100px; border-radius: 10px; margin-bottom: 12px; display: flex; align-items: center; justify-content: center;" :style="`background: ${b.color}22;`">
              <q-icon name="menu_book" size="40px" :style="`color: ${b.color};`" />
            </div>
            <div style="font-size: 15px; font-weight: 600; color: #fff; margin-bottom: 4px;">{{ b.title }}</div>
            <div style="font-size: 12px; color: rgba(255,255,255,0.4); margin-bottom: 8px;">{{ b.author }}</div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span style="font-size: 12px; color: rgba(255,255,255,0.5);">{{ b.category }}</span>
              <span :class="b.available ? 'badge-active' : 'badge-inactive'" style="font-size: 10px; padding: 2px 8px;">
                {{ b.available ? 'Disponible' : 'Prestado' }}
              </span>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>
<script setup>
const books = [
  { id:1, title:'Cálculo Diferencial', author:'Stewart', category:'Matemáticas', available:true,  color:'#6366f1' },
  { id:2, title:'Física Universitaria', author:'Sears',   category:'Física',       available:false, color:'#06b6d4' },
  { id:3, title:'Química General',      author:'Chang',   category:'Química',      available:true,  color:'#10b981' },
  { id:4, title:'Historia de América',  author:'Zinn',    category:'Historia',     available:true,  color:'#f59e0b' },
  { id:5, title:'El Quijote',           author:'Cervantes',category:'Literatura',  available:false, color:'#ec4899' },
  { id:6, title:'Programación en Python',author:'Lutz',   category:'Tecnología',   available:true,  color:'#8b5cf6' },
  { id:7, title:'Biología Celular',     author:'Lodish',  category:'Biología',     available:true,  color:'#14b8a6' },
  { id:8, title:'Economía Básica',      author:'Sowell',  category:'Economía',     available:false, color:'#f97316' },
]
</script>
