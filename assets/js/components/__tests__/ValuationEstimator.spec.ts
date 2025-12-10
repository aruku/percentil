import { mount } from '@vue/test-utils'
import { describe, it, expect, vi } from 'vitest'
import ValuationEstimator from '../ValuationEstimator.vue'

// Mock global fetch
global.fetch = vi.fn()

function createFetchResponse(data: any, ok: boolean = true) {
    return {
        ok,
        json: () => new Promise((resolve) => resolve(data))
    }
}

describe('ValuationEstimator.vue', () => {
    it('renders correctly', () => {
        const wrapper = mount(ValuationEstimator)
        expect(wrapper.find('h2').text()).toBe('Estimate your item value')
        expect(wrapper.find('button').text()).toBe('Get Estimate')
    })

    it('updates form values', async () => {
        const wrapper = mount(ValuationEstimator)

        const brandInput = wrapper.find('#brand')
        await brandInput.setValue('Zara')
        expect((brandInput.element as HTMLInputElement).value).toBe('Zara')

        const categorySelect = wrapper.find('#category')
        await categorySelect.setValue('jackets')
        expect((categorySelect.element as HTMLSelectElement).value).toBe('jackets')
    })

    it('handles successful API submission', async () => {
        const mockData = {
            status: 'success',
            data: {
                estimated_price_min: 20,
                estimated_price_max: 30,
                currency: 'EUR'
            }
        }

        // @ts-ignore
        fetch.mockResolvedValue(createFetchResponse(mockData))

        const wrapper = mount(ValuationEstimator)

        // Fill form
        await wrapper.find('#brand').setValue('Zara')

        // Submit
        await wrapper.find('form').trigger('submit')

        // Check loading state (might be too fast to catch, but we can check calls)
        expect(fetch).toHaveBeenCalledWith('/api/v1/valuation/estimate', expect.objectContaining({
            method: 'POST',
            body: expect.stringContaining('"brand":"Zara"')
        }))

        // Wait for async updates
        await wrapper.vm.$nextTick()
        await new Promise(resolve => setTimeout(resolve, 10)) // simple tick wait
        await wrapper.vm.$nextTick()

        // Check results
        expect(wrapper.find('.result-box').exists()).toBe(true)
        expect(wrapper.find('.price-range').text()).toContain('20 EUR - 30 EUR')
        expect(wrapper.find('.error-box').exists()).toBe(false)
    })

    it('handles API errors', async () => {
        // @ts-ignore
        fetch.mockResolvedValue(createFetchResponse({}, false))

        const wrapper = mount(ValuationEstimator)
        await wrapper.find('#brand').setValue('ErrorBrand')
        await wrapper.find('form').trigger('submit')

        // Wait for async updates
        await wrapper.vm.$nextTick()
        await new Promise(resolve => setTimeout(resolve, 10))
        await wrapper.vm.$nextTick()

        expect(wrapper.find('.error-box').exists()).toBe(true)
        expect(wrapper.find('.error-box').text()).toContain('Error connecting to server')
    })
})
