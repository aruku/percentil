import { createApp } from 'vue'
import ValuationEstimator from './components/ValuationEstimator.vue'

// Only mount if the element exists to avoid errors on pages without the widget
if (document.getElementById('valuation-app')) {
    const app = createApp(ValuationEstimator)
    app.mount('#valuation-app')
}
