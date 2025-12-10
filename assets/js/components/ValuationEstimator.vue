<script setup lang="ts">
import { ref, reactive, computed } from 'vue';

// Types
type Condition = 'new' | 'good' | 'fair';

interface ValidationResult {
  estimated_price_min: number;
  estimated_price_max: number;
  currency: string;
}

// State
const form = reactive({
  brand: '',
  category: 'dresses',
  condition: 'good' as Condition
});

const result = ref<ValidationResult | null>(null);
const isLoading = ref(false);
const error = ref<string | null>(null);

// Constants
const conditions = [
  { value: 'new', label: 'New with tags' },
  { value: 'good', label: 'Good condition' },
  { value: 'fair', label: 'Fair condition' },
];

const categories = [
  { value: 'dresses', label: 'Dresses' },
  { value: 'jackets', label: 'Jackets' },
  { value: 'shirts', label: 'Shirts' },
  { value: 'pants', label: 'Pants' },
];

// Actions
const submitEstimation = async () => {
    isLoading.value = true;
    error.value = null;
    result.value = null;

    try {
        const response = await fetch('/api/v1/valuation/estimate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(form)
        });

        if (!response.ok) {
            throw new Error('Error connecting to server');
        }

        const data = await response.json();
        if (data.status === 'success') {
            result.value = data.data;
        } else {
             throw new Error('Invalid server response');
        }
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Unknown error';
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
  <div class="valuation-estimator">
    <div class="valuation-estimator__card">
      <h2 class="valuation-estimator__title">Estimate your item value</h2>
      
      <form @submit.prevent="submitEstimation" class="valuation-form">
        <!-- Brand Input -->
        <div class="form-group">
          <label for="brand">Brand</label>
          <input 
            id="brand" 
            v-model="form.brand" 
            type="text" 
            placeholder="Ex: Zara, Mango..." 
            required 
            class="form-input"
          />
        </div>

        <!-- Category Select -->
        <div class="form-group">
          <label for="category">Category</label>
          <select id="category" v-model="form.category" class="form-select">
            <option v-for="cat in categories" :key="cat.value" :value="cat.value">
              {{ cat.label }}
            </option>
          </select>
        </div>

        <!-- Condition Select -->
        <div class="form-group">
            <label>Item Condition</label>
            <div class="condition-options">
                <label 
                    v-for="cond in conditions" 
                    :key="cond.value" 
                    class="condition-radio"
                    :class="{ 'condition-radio--active': form.condition === cond.value }"
                >
                    <input type="radio" :value="cond.value" v-model="form.condition" class="sr-only">
                    {{ cond.label }}
                </label>
            </div>
        </div>

        <button type="submit" class="btn-submit" :disabled="isLoading">
            <span v-if="isLoading">Calculating...</span>
            <span v-else>Get Estimate</span>
        </button>
      </form>

      <!-- Results Display -->
      <div v-if="result" class="result-box">
          <h3>Estimated Value</h3>
          <p class="price-range">
              {{ result.estimated_price_min }} {{ result.currency }} - 
              {{ result.estimated_price_max }} {{ result.currency }}
          </p>
          <p class="result-note">Final price subject to manual review.</p>
      </div>

      <!-- Error Display -->
      <div v-if="error" class="error-box">
          {{ error }}
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
// BEM Methodology
.valuation-estimator {
  display: flex;
  justify-content: center;
  padding: 2rem;
  background-color: #f8f9fa;

  &__card {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    width: 100%;
  }

  &__title {
    margin-bottom: 1.5rem;
    text-align: center;
    color: #333;
  }
}

.form-group {
  margin-bottom: 1.5rem;

  label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #555;
  }
}

.form-input, .form-select {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  
  &:focus {
    border-color: #4CAF50;
    outline: none;
  }
}

.condition-options {
    display: flex;
    gap: 0.5rem;
}

.condition-radio {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;

    &--active {
        background-color: #e8f5e9;
        border-color: #4CAF50;
        color: #2e7d32;
        font-weight: bold;
    }
}

.btn-submit {
    width: 100%;
    padding: 1rem;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.2s;

    &:disabled {
        background-color: #a5d6a7;
        cursor: not-allowed;
    }

    &:hover:not(:disabled) {
        background-color: #43a047;
    }
}

.result-box {
    margin-top: 2rem;
    text-align: center;
    padding: 1rem;
    background-color: #e3f2fd;
    border-radius: 8px;
    
    .price-range {
        font-size: 1.5rem;
        font-weight: bold;
        color: #1565c0;
        margin: 0.5rem 0;
    }
}

.error-box {
    margin-top: 1rem;
    padding: 1rem;
    background-color: #ffebee;
    color: #c62828;
    border-radius: 8px;
    text-align: center;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style>
