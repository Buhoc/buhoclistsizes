# Buhoc Tallas en el listado · Módulo gratuito para PrestaShop 9

Muestra las **tallas disponibles debajo de cada producto** en los listados de
PrestaShop: categorías, búsqueda, portada y marcas. El cliente ve qué tallas
quedan sin entrar en la ficha. Funciona con cualquier grupo de atributos
(talla, medida, capacidad…), no solo con las tallas.

Módulo gratuito y de código abierto (licencia MIT) de [Buhoc](https://www.buhoc.com).

📄 **Guía en PDF dentro del módulo** (español e inglés): `docs/readme_es.pdf` y `docs/readme_en.pdf`, enlazadas desde el pie de la configuración.

📖 **Guía completa, instalación paso a paso y preguntas frecuentes:** [www.buhoc.com/tallas-listado-productos-prestashop/](https://www.buhoc.com/tallas-listado-productos-prestashop/)

## Qué hace

- PrestaShop solo envía los colores a la miniatura del producto. Este módulo
  añade las tallas, o el grupo de atributos que elijas.
- **Stock en cuenta:** las tallas agotadas se pueden **tachar**, **ocultar** o
  mostrar como las demás. Una talla está disponible si alguna de sus
  combinaciones tiene stock o se puede pedir sin stock. Respeta la gestión de
  stock y la multitienda.
- **Rápido:** en las categorías y la búsqueda carga las tallas de todos los
  productos de la página en **una sola consulta** (hook
  `actionProductSearchAfter`).
- **Número máximo de tallas** por producto. El resto se muestra como «+3».
- **Texto opcional** delante de las tallas («Tallas:»), traducible a cada
  idioma.
- **Colocación automática** debajo del precio (hook `displayProductListReviews`).
  Funciona con Classic, Hummingbird y la mayoría de temas. O manual, con el hook
  propio que pones donde quieras de la miniatura:

  ```smarty
  {hook h='displayBuhocListSizes' product=$product}
  ```

- Al instalarlo, detecta solo el grupo «Talla» / «Size».
- Estilos ligeros que puedes sobrescribir desde tu tema (clases `.buhoc-sizes`,
  `.buhoc-sizes__item`, `.buhoc-sizes__item--out`).

## Requisitos

- PrestaShop **9.0 o superior** (probado en 9.2.1 con Hummingbird).
- PHP 8.1 o superior.

## Aviso de instalación

Al instalar o actualizar, el módulo envía a buhoc.com el dominio de la tienda,
su nombre y las versiones del módulo, de PrestaShop y de PHP. Así sabemos
cuántas tiendas lo usan. No envía datos de productos, clientes ni pedidos.
Espera como mucho 3 segundos y, si no hay conexión, la instalación sigue
igual. El código está en `sendInstallNotice()`.

## Instalación

1. Descarga `buhoclistsizes-x.y.z.zip` desde
   [Releases](https://github.com/Buhoc/buhoclistsizes/releases). No uses el
   botón «Download ZIP» de GitHub: crea una carpeta con otro nombre y
   PrestaShop no reconoce el módulo.
2. En el back office, ve a **Módulos → Gestor de módulos → Subir un módulo**.
3. Pulsa **Configurar**, revisa el grupo de atributos y guarda.

Si usas la colocación manual, edita
`templates/catalog/_partials/miniatures/product.tpl` en un **tema hijo**, para
que las actualizaciones del tema no borren el cambio.

## Idiomas

Inglés y español incluidos.

---

## English

Install notice: on install and upgrade the module sends buhoc.com the shop domain and name and the module, PrestaShop and PHP versions, so we know how many shops use it. No product, customer or order data is sent.

**Buhoc Sizes in Product Lists** is a free PrestaShop 9 module. It shows the
available **sizes under each product** in category, search, home and brand
lists, next to the colours the theme already shows. It works with any attribute
group.

- Sold-out sizes can be crossed out, hidden or shown as normal. Stock
  management, backorders and multistore are respected.
- On listing pages, one query loads the sizes for every product
  (`actionProductSearchAfter`).
- You can set a maximum number of sizes (the rest show as "+3") and an optional
  translatable label.
- Placement is automatic under the price (`displayProductListReviews`, works with
  Classic and Hummingbird). For manual placement, use
  `{hook h='displayBuhocListSizes' product=$product}`.
- Install the zip from [Releases](https://github.com/Buhoc/buhoclistsizes/releases),
  not GitHub's "Download ZIP".

PDF guide in English and Spanish inside the module (`docs/readme_en.pdf`), linked from the configuration footer.

Full guide (in Spanish): https://www.buhoc.com/tallas-listado-productos-prestashop/

Requires PrestaShop 9.0+ (tested on 9.2.1) and PHP 8.1+. MIT licensed.

---

Desarrollado por [Buhoc](https://www.buhoc.com) · Módulos para PrestaShop.
