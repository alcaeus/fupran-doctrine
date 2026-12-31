import { Controller } from '@hotwired/stimulus'
import * as Turbo from '@hotwired/turbo'

// Loads the page of a day that is clicked in a chart with days on its x axis into a frame, keeping the rest of the page's
// selection. Turbo adds the visit to the history.
export default class extends Controller {
    static values = {
        url: String,
        frame: { type: String, default: 'station-day' },
    }

    // The chart is rendered by a child element, which announces it once it has been created
    connect() {
        this.element.addEventListener('chartjs:connect', (event) => {
            const chart = event.detail.chart

            chart.options.onClick = (clickEvent) => {
                const points = chart.getElementsAtEventForMode(clickEvent, 'nearest', { intersect: false }, true)
                if (points.length === 0) {
                    return
                }

                const point = chart.data.datasets[points[0].datasetIndex].data[points[0].index]
                // Dates are formatted as Y-m-dTH:i:s
                const day = point.x.slice(0, 10)

                const url = new URL(this.urlValue, window.location.origin)
                const current = new URLSearchParams(window.location.search)
                current.forEach((value, key) => url.searchParams.set(key, value))
                url.searchParams.set('day', day)

                Turbo.visit(url.toString(), { frame: this.frameValue, action: 'advance' })
            }
            chart.options.onHover = (hoverEvent, elements) => {
                hoverEvent.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default'
            }
            chart.update()
        })
    }
}
