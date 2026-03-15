# 贡献指南

感谢您考虑为 AISOC 做出贡献！

## 如何贡献

### 报告问题

如果您发现了 bug 或有功能建议，请：

1. 在 [Issues](https://github.com/your-username/aisoc/issues) 中搜索是否已有相关问题
2. 如果没有，创建新的 Issue，包含：
   - 问题描述
   - 复现步骤
   - 期望行为
   - 实际行为
   - 环境信息（PHP版本、操作系统等）

### 提交代码

1. **Fork 项目**
   ```bash
   git clone https://github.com/your-username/aisoc.git
   cd aisoc
   ```

2. **创建分支**
   ```bash
   git checkout -b feature/your-feature-name
   ```

3. **编写代码**
   - 遵循 PSR-12 编码规范
   - 添加必要的注释
   - 保持代码简洁

4. **提交更改**
   ```bash
   git add .
   git commit -m "feat: 添加新功能描述"
   ```

   提交信息格式：
   - `feat:` 新功能
   - `fix:` 修复 bug
   - `docs:` 文档更新
   - `refactor:` 代码重构
   - `style:` 代码格式

5. **推送分支**
   ```bash
   git push origin feature/your-feature-name
   ```

6. **创建 Pull Request**
   - 描述您的更改
   - 关联相关 Issue

## 开发环境搭建

```bash
# 安装依赖
cd code && composer install

# 配置环境
cp .env.example .env
# 编辑 .env

# 启动服务
php think run
```

## 代码规范

- 遵循 PSR-12 编码规范
- 类名使用 PascalCase
- 方法名使用 camelCase
- 变量名使用 snake_case
- 添加必要的类型声明

## 目录结构

```
code/app/
├── controller/    # 控制器
├── model/         # 模型
├── service/       # 服务层
└── view/          # 视图
```

## 联系方式

- 作者：汤青松
- 邮箱：78778443@qq.com
- 微信：songboy8888
