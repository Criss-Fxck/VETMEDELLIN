'use client';

import useSWR, { mutate } from 'swr';
import type {
  Dueno, Mascota, Medico, Cita, HistoriaClinica,
  Vacuna, Producto, Factura, AlianzaExterna, Proveedor, Servicio,
  DuenoFormData, MascotaFormData, MedicoFormData, CitaFormData,
  ProductoFormData, HistoriaClinicaFormData, ReporteFinanciero, AlertaVacuna
} from '@/lib/types';

const BACKEND_URL = 'http://localhost/vetmedellin-backend';

// ===========================================
// Mock data de respaldo para módulos secundarios
// ===========================================
const MOCK_REPORTE_FINANCIERO: ReporteFinanciero[] = [
  { mes: 'Mayo', anio: 2026, total_ingresos: 3200000, total_facturas: 60 },
];

// Fetcher universal para conectar con PHP
const phpFetcher = (url: string) => fetch(url).then(res => res.json());

// ===========================================
// Duenos Hook
// ===========================================
export function useDuenos() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Dueno[]>(
    `${BACKEND_URL}/duenos.php`,
    phpFetcher
  );

  const create = async (formData: DuenoFormData) => {
    const response = await fetch(`${BACKEND_URL}/duenos.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    await revalidate();
    return response.json();
  };

  const update = async (id: number, formData: Partial<DuenoFormData>) => {
    const response = await fetch(`${BACKEND_URL}/duenos.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, ...formData })
    });
    await revalidate();
    return response.json();
  };

  const remove = async (id: number) => {
    await fetch(`${BACKEND_URL}/duenos.php?id=${id}`, { method: 'DELETE' });
    await revalidate();
  };

  return { data: data || [], isLoading, error, create, update, remove, refetch: revalidate };
}

// ===========================================
// Mascotas Hook
// ===========================================
export function useMascotas() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Mascota[]>(
    `${BACKEND_URL}/mascotas.php`,
    phpFetcher
  );

  const create = async (formData: MascotaFormData) => {
    const response = await fetch(`${BACKEND_URL}/mascotas.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    await revalidate();
    return response.json();
  };

  const update = async (id: number, formData: Partial<MascotaFormData>) => {
    const response = await fetch(`${BACKEND_URL}/mascotas.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, ...formData })
    });
    await revalidate();
    return response.json();
  };

  const remove = async (id: number) => {
    await fetch(`${BACKEND_URL}/mascotas.php?id=${id}`, { method: 'DELETE' });
    await revalidate();
  };

  return { data: data || [], isLoading, error, create, update, remove, refetch: revalidate };
}

// ===========================================
// Medicos Hook
// ===========================================
export function useMedicos() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Medico[]>(
    `${BACKEND_URL}/medicos.php`,
    phpFetcher
  );

  const create = async (formData: MedicoFormData) => {
    const response = await fetch(`${BACKEND_URL}/medicos.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    await revalidate();
    return response.json();
  };

  const update = async (id: number, formData: Partial<MedicoFormData>) => {
    const response = await fetch(`${BACKEND_URL}/medicos.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, ...formData })
    });
    await revalidate();
    return response.json();
  };

  const remove = async (id: number) => {
    await fetch(`${BACKEND_URL}/medicos.php?id=${id}`, { method: 'DELETE' });
    await revalidate();
  };

  return { data: data || [], isLoading, error, create, update, remove, refetch: revalidate };
}

// ===========================================
// Citas Hook
// ===========================================
export function useCitas() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Cita[]>(
    `${BACKEND_URL}/citas.php`,
    phpFetcher
  );

  const create = async (formData: CitaFormData) => {
    const response = await fetch(`${BACKEND_URL}/citas.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    await revalidate();
    return response.json();
  };

  const update = async (id: number, formData: Partial<CitaFormData>) => {
    const response = await fetch(`${BACKEND_URL}/citas.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, ...formData })
    });
    await revalidate();
    return response.json();
  };

  const remove = async (id: number) => {
    await fetch(`${BACKEND_URL}/citas.php?id=${id}`, { method: 'DELETE' });
    await revalidate();
  };

  return { data: data || [], isLoading, error, create, update, remove, refetch: revalidate };
}

// ===========================================
// Hooks Conectados a la Base de Datos
// ===========================================

export function useVacunas() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Vacuna[]>(
    `${BACKEND_URL}/vacunas.php`,
    phpFetcher
  );
  return { data: data || [], isLoading, error, refetch: revalidate };
}

export function useAlianzas() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<AlianzaExterna[]>(
    `${BACKEND_URL}/alianzas_externas.php`,
    phpFetcher
  );
  return { data: data || [], isLoading, error, refetch: revalidate };
}

export function useReporteFinanciero() { 
  return { data: MOCK_REPORTE_FINANCIERO, isLoading: false, error: null }; 
}

export function useProductos() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Producto[]>(`${BACKEND_URL}/productos.php`, phpFetcher);
  return { data: data || [], isLoading, error, create: async () => {}, update: async () => {}, remove: async () => {}, refetch: revalidate };
}

export function useFacturas() {
  const { data, error, isLoading, mutate: revalidate } = useSWR<Factura[]>(
    `${BACKEND_URL}/facturas.php`,
    phpFetcher
  );

  const create = async (formData: Omit<Factura, 'id_factura'>) => {
    const response = await fetch(`${BACKEND_URL}/facturas.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    
    if (!response.ok) {
      const errData = await response.json().catch(() => ({}));
      throw new Error(errData.message || 'Error en el servidor de facturas');
    }
    
    const result = await response.json();
    if (result && result.success === false) {
      throw new Error(result.message || 'Error al guardar la factura');
    }
    
    await revalidate();
    return result;
  };

  const update = async (id: number, formData: Partial<Factura>) => {
    const response = await fetch(`${BACKEND_URL}/facturas.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id_factura: id, ...formData })
    });
    
    if (!response.ok) {
      const errData = await response.json().catch(() => ({}));
      throw new Error(errData.message || 'Error al actualizar la factura');
    }
    
    const result = await response.json();
    if (result && result.success === false) {
      throw new Error(result.message || 'Error al modificar la factura');
    }
    
    await revalidate();
    return result;
  };

  const remove = async (id: number) => {
    const response = await fetch(`${BACKEND_URL}/facturas.php?id=${id}`, { 
      method: 'DELETE' 
    });
    if (!response.ok) {
      const errData = await response.json().catch(() => ({}));
      throw new Error(errData.message || 'Error al eliminar la factura');
    }
    await revalidate();
  };

  return { 
    data: data || [], 
    isLoading, 
    error, 
    create, 
    update, 
    remove, 
    refetch: revalidate,
    mutate: revalidate   
  };
}

// ===========================================
// Historias Clínicas Hook
// ===========================================
export function useHistorias(mascotaId?: number) {
  const { data, error, isLoading, mutate: revalidate } = useSWR<HistoriaClinica[]>(
    `${BACKEND_URL}/historias.php`,
    phpFetcher
  );

  const create = async (formData: HistoriaClinicaFormData) => {
    const response = await fetch(`${BACKEND_URL}/historias.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });
    await revalidate();
    return response.json();
  };

  const update = async (id: number, formData: Partial<HistoriaClinicaFormData>) => {
    const response = await fetch(`${BACKEND_URL}/historias.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, ...formData })
    });
    await revalidate();
    return response.json();
  };

  const remove = async (id: number) => {
    await fetch(`${BACKEND_URL}/historias.php?id=${id}`, { method: 'DELETE' });
    await revalidate();
  };

  return { 
    data: data || [], 
    isLoading, 
    error, 
    create, 
    update, 
    remove, 
    refetch: revalidate 
  };
}