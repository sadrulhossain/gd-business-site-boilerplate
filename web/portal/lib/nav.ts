import type { NavLink, Section } from './api'
import { localePath, type Messages } from './i18n'
import { SECTION_PAGES } from './section-page'

export interface NavItem {
  key: string
  label: string
  href: string
}

export interface SiteNav {
  /** Links of the header (and its mobile menu), in order. The contact item is not here: it is the button. */
  header: NavItem[]
  /** The header's call-to-action button: the menu item that targets the contact page. */
  cta: NavItem | null
  /** The footer's important links. */
  footer: NavItem[]
}

/** Targets that point at a home-page section: such an item is hidden while its section is hidden. */
const SECTION_TARGETS = ['about', 'services', 'pricing', 'testimonials', 'gallery', 'faq', 'team']

/** The menu used until one is saved in the admin: Home, every section, Blog, Contact. */
function defaultLinks(messages: Messages): NavLink[] {
  const labels = messages.nav.labels as Record<string, string>
  const link = (target: string, label: string): NavLink => ({ id: 0, label, target, url: null, is_visible: true, show_in_footer: true })

  return [
    link('home', messages.nav.home),
    ...SECTION_TARGETS.map((t) => link(t, labels[t] ?? t)),
    link('blog', messages.nav.blog),
    link('contact', messages.nav.contact),
  ]
}

function hrefOf(locale: string, item: NavLink): string {
  switch (item.target) {
    case 'home':
      return localePath(locale)
    case 'contact':
      return localePath(locale, '/contact')
    case 'blog':
      return localePath(locale, '/blog')
    case 'custom': {
      const url = item.url ?? '/'

      return url.startsWith('/') ? localePath(locale, url) : url
    }
    default:
      return SECTION_PAGES[item.target] ? localePath(locale, SECTION_PAGES[item.target]!) : `${localePath(locale)}#${item.target}`
  }
}

/**
 * The header and footer menus. `items` is the menu saved in the admin (Content > Site menu); with none, the default menu is
 * built from the sections and the message files. A section item is left out while its section is hidden.
 */
export function siteNav(locale: string, sections: Section[], messages: Messages, items: NavLink[]): SiteNav {
  const keys = new Set(sections.map((s) => s.key))
  const usable = (items.length > 0 ? items : defaultLinks(messages)).filter((i) => !SECTION_TARGETS.includes(i.target) || keys.has(i.target))
  const toItem = (i: NavLink, n: number): NavItem => ({ key: `${i.target}-${i.id}-${n}`, label: i.label, href: hrefOf(locale, i) })
  const header = usable.filter((i) => i.is_visible)
  const cta = header.find((i) => i.target === 'contact')

  return {
    header: header.filter((i) => i.target !== 'contact').map(toItem),
    cta: cta ? toItem(cta, 0) : null,
    footer: usable.filter((i) => i.show_in_footer).map(toItem),
  }
}
