import town from './town.mjs'
export const handler = async event => {
  const r = await town(new Request('https://icomplypropertyservices.co.uk' + event.path))
  return { statusCode: r.status, headers: Object.fromEntries(r.headers), body: await r.text() }
}
