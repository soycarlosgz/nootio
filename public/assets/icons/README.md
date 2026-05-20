# 🎨 Guía de Exportación de Iconos (Illustrator/Affinity -> Vue 3)

Este documento contiene las reglas de preparación y exportación en Adobe Illustrator/Affinity para asegurar que los iconos SVG sean 100% compatibles con nuestro componente wrapper de Vue 3.

---

## 1. Reglas en el Lienzo (Diseño)
* **Mesas de Trabajo:** Usar una mesa por categoría.
* **Slices** Usar los slices para cara icono,y nombrar de acuerdo al icono: a,b,1,3. Ya que es el nombre que tendrá por default el archivo a.svg, 1.svg, etc. 
* **Color:** Pintar todo el diseño en **Negro Puro (`#000000`)**. Esto evita que Illustrator/Affinity inyecte atributos de color forzados en el código.
* **Trazos:** No dejar líneas vivas. Seleccionar todo -> `Objeto > Expandir` (marcar Relleno y Trazo).

---

## 2. Ajustes de Exportación (Para Pantallas)
Ir a `Archivo > Exportar > Exportar para pantallas` (`Ctrl + Alt + E` / `Cmd + Opt + E`), seleccionar formato **SVG**, hacer clic en el **engranaje de ajustes** y configurar exactamente así:

* 🔹 **Convertir Texto en curvas:** `[X] Activado` *Para que no exporte el font, y exporte en su lguar la forma*.
* 🔹 **Estilo (Styling):** `Sin estilos` (Inline Styles) -> *Elimina clases basura como .st0*.
* 🔹 **Id del objeto (Object IDs):** `Mínimo` (Minimal) -> *Evita IDs genéricos innecesarios*.
* 🔹 **Decimales (Minify):** `2` -> *Reduce el peso de las coordenadas matemáticas*.
* 🔹 **Minimizar (Minify):** `[X] Activado` -> *Elimina espacios en blanco y saltos de línea*.
* 🔹 **Capas con respuesta (Responsive):** `[X] Activado` -> *Elimina width/height fijos y mantiene el viewBox*.

---

## 3. Integración en el Wrapper de Vue 3
Dado que Illustrator/Affinity no inyecta `fill="currentColor"` por defecto, asegurar la herencia de color aplicando este estilo global/deep en el componente CSS de Vue:

**Comprobado que con exportar el svg desde afinity by canva, y copypastear a assets/iconos, funciona!**

```css
.icono-wrapper :deep(svg),
.icono-wrapper :deep(path) {
  fill: currentColor;
}
