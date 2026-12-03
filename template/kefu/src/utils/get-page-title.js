import defaultSettings from '@/settings'

const title = defaultSettings.title || 'VK客服工作台'

export default function getPageTitle(pageTitle) {
  if (pageTitle) {
    return `${pageTitle} - ${title}`
  }
  return `${title}`
}
