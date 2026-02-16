<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminServicesController extends Controller
{
    /**
     * عرض قائمة الخدمات
     */
    public function index()
    {
        $services = Service::latest()->paginate(20);
        
        return view('admin.services.index', compact('services'));
    }

    /**
     * صفحة إنشاء خدمة جديدة
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * حفظ الخدمة الجديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:services',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);
        
        Service::create($request->all());
        
        return redirect()->route('admin.services.index')
                       ->with('success', 'تم إنشاء الخدمة بنجاح');
    }

    /**
     * تحرير الخدمة
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        
        return view('admin.services.edit', compact('service'));
    }

    /**
     * تحديث الخدمة
     */
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:services,name,' . $id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);
        
        $service->update($request->all());
        
        return redirect()->route('admin.services.index')
                       ->with('success', 'تم تحديث الخدمة بنجاح');
    }

    /**
     * تبديل حالة الخدمة (تفعيل/تعطيل)
     */
    public function toggleStatus($id)
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => !$service->is_active]);
        
        $status = $service->is_active ? 'مفعلة' : 'معطلة';
        
        return redirect()->route('admin.services.index')
                       ->with('success', "تم تغيير حالة الخدمة إلى: {$status}");
    }

    /**
     * حذف الخدمة
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        
        // التحقق من عدم وجود مستخدمين مشتركين في الخدمة
        if ($service->users()->exists()) {
            return redirect()->route('admin.services.index')
                           ->with('error', 'لا يمكن حذف الخدمة، هناك مستخدمون مشتركون فيها');
        }
        
        $service->delete();
        
        return redirect()->route('admin.services.index')
                       ->with('success', 'تم حذف الخدمة بنجاح');
    }
}
