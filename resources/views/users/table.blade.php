<div class="col-12">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">User Management</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped" role="table">
                <thead>
                    <tr>
                        <th style="width: 10px" scope="col">#</th>
                        <th scope="col">Email</th> {{-- เปลี่ยนจาก Username เป็น Email --}}
                        <th scope="col">Name</th>
                        <th style="width: 200px" scope="col">Tools</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- เริ่มวนลูปข้อมูล Users --}}
                    @foreach($users as $index => $user)
                    <tr class="align-middle">
                        <td>{{ $index + 1 }}.</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->name }}</td>
                        <td>
                            {{-- ปุ่มแก้ไข --}}
                            <a class="btn btn-warning mr-2" href="{{ route('users.edit', $user->id) }}">
                                Edit
                            </a>
                            
                            {{-- ปุ่มลบ (ต้องใช้ Form เพื่อส่ง Method DELETE) --}}
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('ยืนยันการลบข้อมูลหรือไม่?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger ml-2" type="submit">Del</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    {{-- จบการวนลูป --}}
                    
                    {{-- กรณีไม่มีข้อมูล --}}
                    @if($users->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center">ไม่พบข้อมูลผู้ใช้งาน</td>
                    </tr>
                    @endif

                </tbody>
            </table>
        </div>
        </div>
</div>