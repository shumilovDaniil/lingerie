const {createRequire} = require('node:module')
const path = require('node:path')
const list = s => s ? s.split(',').map(Number) : []
async function main(){
  const [address,frames,breaks] = process.argv.slice(2)
  const url = new URL(address)
  if (!['http:','https:'].includes(url.protocol) || !['localhost','127.0.0.1','[::1]'].includes(url.hostname)) throw Error('Use a local development server')
  const points = [320,360,390,430,540,768,900,1024,1280,1366,1440,1600,1920,...list(frames),...list(breaks).flatMap(w=>[w-1,w,w+1])]
  if(points.some(w=>!Number.isInteger(w)||w<1||w>10000)) throw Error('Invalid width')
  const widths = [...new Set(points)].sort((a,b)=>a-b)
  const {chromium} = createRequire(path.resolve('package.json'))('playwright')
  const browser = await chromium.launch({channel:process.env.PW_CHANNEL||undefined})
  try {
    const page = await browser.newPage({viewport:{width:widths[0],height:900},deviceScaleFactor:1})
    const response = await page.goto(url.href)
    if (!response?.ok()) throw Error('HTTP '+response?.status())
    const failures=[]
    const sequence=widths.concat(widths.slice(0,-1).reverse())
    for(const width of sequence){
      await page.setViewportSize({width,height:900})
      await page.waitForTimeout(150)
      const delta=await page.evaluate(async()=>{
        await document.fonts.ready
        const root=document.documentElement
        return root.scrollWidth-root.clientWidth
      })
      if(delta>0) failures.push({width,overflowPx:delta})
    }
    console.log(JSON.stringify({widths,checks:sequence.length,failures}))
    if(failures.length) process.exitCode=1
  } finally {await browser.close()}
}
main().catch(e=>{console.error(e.message);process.exitCode=2})
