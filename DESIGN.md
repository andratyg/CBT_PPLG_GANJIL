# DESIGN.md — CBT PPLG Portal Guest Dashboard

## Direction Summary
Editorial storybook illustration theme combining structured academic clarity with warm textured gouache artwork, adapted to match the layout hierarchy of `mini-gramedia` while preserving Tailwind CSS compatibility across CBT PPLG.

## Identity & Character
- **Product:** CBT PPLG — Portal Pembelajaran & Evaluasi Digital (SMK Wikrama Bogor)
- **Mood:** Warm, calm, crafted editorial classroom atmosphere
- **Dials:** ENERGY 3 / RHYTHM 3 / MOTION 1 (hover lifts and crisp focus transitions, zero gratuitous floating loops)

## Color Palette
- **Primary Dark Slate Teal:** `#243642` (top navbar, dark feature band, primary CTA pills, dark footer contrast anchor)
- **Warm Cream Parchment:** `#F5EBDC` (lower content canvas, feature card surfaces `#F7EEDB`)
- **Terracotta Focal Accent:** `#C94A38` (brand highlight, bottom display heading, accent circular badges, primary form action)
- **Muted Sage & Dusty Teal:** `#9BB7B0` (hero upper sky transition, badge accent), `#4E7B7D` (secondary card tint, circular ring)
- **Text Ink:** `#1E293B` (high contrast dark ink on cream), `#F8FAFC` / `#E2E8F0` (high contrast text on `#243642`)

## Typography
- **Display Serif:** `Fraunces` (editorial expressive headlines matching the warmth of the illustration style)
- **UI Body Sans:** `Plus Jakarta Sans` (crisp readable tables, badges, controls, and navigation)

## Layout Rhythm
1. Dark Slate Top Bar (`#243642`): Brand script left, centered navigation links (`Beranda`, `Materi`, `Latihan & Tugas`, `Kuis & Ujian`, `Nilai Saya`), three utility circular action pills right (including Login Guru).
2. Illustrated Full-Width Hero (`#A8C3BC` -> `#F5EBDC`): Asymmetric left typography + CTA, right coastal architectural school pavilion illustration.
3. Dark Slate Feature Band (`#243642`): Dynamic **Daftar BAB Terbaru** from database (top 3 chapters with real materi counts and direct links).
4. Cream Spotlight Band (`#F5EBDC`): Dynamic **Tugas & Kuis Aktif** from database rendered as 4 circular illustrated medallions with status pills, deadlines/durations, and direct links.
5. Split Quick Portal & Footer (`#F5EBDC` -> `#243642`): Left editorial heading + concise overview, center student duo illustration, right functional Rombel & Siswa selector connecting directly to `/nilai` & `/tugas`.
