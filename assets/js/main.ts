import { createSSRApp } from 'vue'
import ValuationEstimator from './components/ValuationEstimator.vue'

export function createApp() {
    const app = createSSRApp(ValuationEstimator)
    return { app }
}
