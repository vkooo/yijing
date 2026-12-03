let wmDiv = null
let lastText = ''

const watermark = {}

watermark.set = (text) => {
  if (!text) return
  if (wmDiv && lastText === text) return

  lastText = text

  const dpr = window.devicePixelRatio || 1
  const screenWidth = window.innerWidth
  const screenHeight = window.innerHeight

  const canvas = document.createElement('canvas')
  canvas.width = screenWidth * dpr
  canvas.height = screenHeight * dpr
  canvas.style.width = screenWidth + 'px'
  canvas.style.height = screenHeight + 'px'

  const ctx = canvas.getContext('2d')
  ctx.scale(dpr, dpr)

  ctx.clearRect(0, 0, screenWidth, screenHeight)

  // ===== 水印参数 =====
  const gapX = 160   // 横向间距（越小越密）
  const gapY = 120   // 纵向间距
  const rotate = -20 * Math.PI / 180

  ctx.font = '13px Microsoft YaHei'
  ctx.fillStyle = 'rgba(180,180,180,0.22)'
  ctx.textAlign = 'center'
  ctx.textBaseline = 'middle'

  // 旋转坐标系
  ctx.save()
  ctx.rotate(rotate)

  // 计算旋转后可覆盖的范围
  const maxWidth = screenWidth * 2
  const maxHeight = screenHeight * 2

  for (let x = -maxWidth; x < maxWidth; x += gapX) {
    for (let y = -maxHeight; y < maxHeight; y += gapY) {
      ctx.fillText(text, x, y)
    }
  }

  ctx.restore()

  if (!wmDiv) {
    wmDiv = document.createElement('div')
    wmDiv.style.pointerEvents = 'none'
    wmDiv.style.position = 'fixed'
    wmDiv.style.left = '0'
    wmDiv.style.top = '0'
    wmDiv.style.width = '100%'
    wmDiv.style.height = '100%'
    wmDiv.style.zIndex = '9999'
    document.body.appendChild(wmDiv)
  }

  wmDiv.style.background = `url(${canvas.toDataURL()}) no-repeat`
}

watermark.remove = () => {
  if (wmDiv) {
    wmDiv.remove()
    wmDiv = null
    lastText = ''
  }
}

export default watermark