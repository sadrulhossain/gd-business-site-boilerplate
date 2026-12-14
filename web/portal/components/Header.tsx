import Link from 'next/link'
import { getNav, type Section, type Settings } from '../lib/api'
import { defaultLocale, localePath, locales, type Messages } from '../lib/i18n'
import { siteNav } from '../lib/nav'
import { LanguageSwitcher } from './LanguageSwitcher'
import { MobileNav } from './MobileNav'
import { SiteLogo } from './SiteLogo'

const navLink = 'rounded-full px-3 py-2 text-[0.95rem] font-medium text-ink-muted transition-colors hover:bg-brand-50 hover:text-brand-700'

/** Sticky glass header: logo, the links saved in the admin (Content > Site menu) and the contact button. */
export async function Header({ locale, settings, sections, messages }: { locale: string; settings: Settings; sections: Section[]; messages: Messages }) {
  const home = localePath(locale)
  const { header: links, cta } = siteNav(locale, sections, messages, await getNav(locale))
  const switcher = locales.length > 1 && <LanguageSwitcher current={locale} label={messages.language.label} locales={locales} unprefixed={defaultLocale} />

  return (
    <header className="sticky top-0 z-40 border-b border-line/70 bg-surface/80 backdrop-blur-lg">
      <div className="relative mx-auto flex w-[92%] max-w-7xl items-center justify-between gap-4 py-3">
        <Link href={home} className="min-w-0 shrink">
          <SiteLogo settings={settings} />
        </Link>

        <nav aria-label={messages.nav.label} className="hidden items-center gap-1 md:flex">
          {links.map((l) => (
            <Link key={l.key} href={l.href} className={navLink}>
              {l.label}
            </Link>
          ))}
          {switcher}
          {cta && (
            <Link href={cta.href} className="ms-2 rounded-full bg-brand-600 px-5 py-2.5 text-[0.95rem] font-semibold text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-lift">
              {cta.label}
            </Link>
          )}
        </nav>

        <MobileNav label={messages.nav.label}>
          <nav aria-label={messages.nav.label} className="flex flex-col gap-1">
            {links.map((l) => (
              <Link key={l.key} href={l.href} className="rounded-md px-4 py-3 text-lg font-medium text-ink hover:bg-brand-50">
                {l.label}
              </Link>
            ))}
            {cta && (
              <Link href={cta.href} className="mt-2 rounded-full bg-brand-600 px-5 py-3 text-center text-lg font-semibold text-white">
                {cta.label}
              </Link>
            )}
            {switcher && <div className="mt-3 flex justify-center">{switcher}</div>}
          </nav>
        </MobileNav>
      </div>
    </header>
  )
}
